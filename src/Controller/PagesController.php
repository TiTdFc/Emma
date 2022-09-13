<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 4/28/21
 * Time: 2:00 PM
 */

namespace App\Controller;

use App\Entity\Entry;
use App\Entity\TrainingEntry;
use App\Entity\TrainingEvent;
use App\Entity\GoalSettingDataExample;
use App\Entity\MachineLearningDecision;
use App\Entity\Page;
use App\Entity\UserLog;
use App\Repository\UserLogRepository;
use App\Utility\Uuid;
use DateTime;
use PhpParser\Node\Expr\Array_;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


/**
 * Class PagesController
 * @package App\Controller
 * @Route("/pages")
 */
class PagesController extends AbstractController
{
	/**
	 * @Route("/load/{id}", name="pages_load")
	 *
	 * @param $id
	 *
	 * @return Response
	 * @throws \Exception
	 */
	public function pagesLoad($id)
	{
		$doctrine = $this->getDoctrine();
		$user = $this->getUser();

		$pagesRepo = $doctrine->getRepository(Page::class);
		$page = $pagesRepo->findOneBy(array('id' => $id));

		if ($page) {

            $entityManager = $this->getDoctrine()->getManager();
            $user->setPageNumber($page->getId());
            $entityManager->persist($user);
            $entityManager->flush();

            $exampleRepo = $doctrine->getRepository(GoalSettingDataExample::class);
            $example = $exampleRepo->findOneBy(array('lessonId' => $page->getLessonId()));

			$modelName = $page->getModel();
			$template = $page->getTemplate();

			// some pages don't have a model
			if (!$modelName) {
				$model = null;
			}
			// some pages require model found by user id and lesson id
			else if ($modelName === 'WebFormOneData' || $modelName === 'GoalSettingStrategies' || $modelName === 'GoalSettingData') {
				$modelRepo = $doctrine->getRepository("App\Entity\\$modelName");
				$model = $modelRepo->findBy(array('userId' => $user->getId(), 'lessonId' => $page->getLessonId()), array('id' => 'DESC'), 1);
                $model = $model[0];
			} else {
				$modelRepo = $doctrine->getRepository("App\Entity\\$modelName");
				$model = $modelRepo->findOneBy(array('id' => $page->getModelId()));
			}

            // Need to handle the machine learning script in place of web form four
            if ($modelName === 'WebFormFour') {
                // First get all the user's logs from the training

                /** @var UserLogRepository $logRepo */
                $logRepo = $doctrine->getRepository(UserLog::class);
	            $mldRepo = $doctrine->getRepository(MachineLearningDecision::class);

                // Get most recent decision
	            $mld = $mldRepo->findMostRecentMLDByUser($user->getId());

				if (null !== $mld) {
					$logs = $logRepo->findBoundedByMLDecisions($user->getId(), $mld);

				} else {
					$logs = $logRepo->findBy(array('userId' => $user->getId()));
				}

                $now = new DateTime('now');

                $path = '/usr/custom/p_test.csv';
                $pathTwo = $_SERVER["DOCUMENT_ROOT"] . '/csv/' . $user->getUsername() . "_" . $now->format('Y-m-d H:i:s');

                // open file
                $file = fopen($path, 'w');
                $fileTwo = fopen($pathTwo, 'w');

                // save the column headers
                fputcsv($file, array('id', 'user_id', 'page_id', 'time_stamp', 'action', 'object_clicked'));
                fputcsv($fileTwo, array('id', 'user_id', 'page_id', 'time_stamp', 'action', 'object_clicked'));

                // Need to save logs to a csv file that can be accessed by the python script
                foreach ($logs as $log) {
                    fputcsv($file, array($log->getId(), $log->getUserId(), $log->getPageId(), $log->getTimeStamp()->format('Y-m-d H:i:s'), $log->getAction(), $log->getObjectClicked()));
                    fputcsv($fileTwo, array($log->getId(), $log->getUserId(), $log->getPageId(), $log->getTimeStamp()->format('Y-m-d H:i:s'), $log->getAction(), $log->getObjectClicked()));
                }
                fputcsv($file, array('0', '0', '0', $now->format('Y-m-d H:i:s'), 'module_end', 'none'));
                fputcsv($fileTwo, array('0', '0', '0', $now->format('Y-m-d H:i:s'), 'module_end', 'none'));

                fclose($file);
                fclose($fileTwo);

                $pythonPath = $this->getParameter('pythonPath');
                $scriptPath = $this->getParameter('mlScriptPath');
                $process = new Process([$pythonPath, $scriptPath]);
                $process->run();

                // executes after the command finishes
                if (!$process->isSuccessful()) {
                    throw new ProcessFailedException($process);
                }

                $output = $process->getOutput();

                $entityManager = $this->getDoctrine()->getManager();
                $mlDecision = new MachineLearningDecision();
                $mlDecision->setUserId($user->getId());
                $mlDecision->setCurrentPageId($page->getId());

                // 0, user goes back; 1, user goes forward. Pull page id's from the model
                if (intval($output) == 0) {
                    $mlDecision->setDecisionPageId($model->getBackId());
                    $entityManager->persist($mlDecision);
                    $entityManager->flush();

                    return $this->redirectToRoute('pages_load', ['id' => $model->getBackId()]);
                } elseif (intval($output) == 1) {
                    $mlDecision->setDecisionPageId($model->getNextId());
                    $entityManager->persist($mlDecision);
                    $entityManager->flush();

                    return $this->redirectToRoute('pages_load', ['id' => $model->getNextId()]);
                } else {
                    // @todo - should find out what to do if we don't get a 1 or a 0 back from the script
                    throw new \Exception("Invalid decision output");
                }


            }

			// Adding in events for the last 6 skills quizzes - checking whether event has been added before creating
            if ($modelName === 'SkillsQuiz') {
                if ($page->getModelId() === 5) {
                    //remove all events
                    $this->deleteEvents();

                    // check if event exists
                    $eventRepo = $doctrine->getRepository(TrainingEvent::class);
                    $event = $eventRepo->findOneBy(array('participantId' => $user->getId(), 'taskTitle' => 'Lunch with Mary', 'eventDate' => new DateTime('July 3rd, 2021')));

                    if (!$event) {
                        $entityManager = $this->getDoctrine()->getManager();
                        $event = new TrainingEvent();

                        $event = $this->addEventDefaults($event);

                        $event->setParticipantId($user->getId());
                        $event->setEventDate(new DateTime('July 3rd, 2021'));
                        $event->setTaskTitle('Lunch with Mary');
                        $event->setStartTime(new DateTime('July 3rd, 2021 12:30pm'));
                        $event->setEndTime(new DateTime('July 3rd, 2021 1:30pm'));

                        $entityManager->persist($event);
                        $entityManager->flush();
                    }
                }

                if ($page->getModelId() === 6) {
                    //remove all events
                    $this->deleteEvents();

                    // check if event exists
                    $eventRepo = $doctrine->getRepository(TrainingEvent::class);
                    $event = $eventRepo->findOneBy(array('participantId' => $user->getId(), 'taskTitle' => 'Breakfast with John', 'eventDate' => new DateTime('August 3rd, 2021')));

                    if (!$event) {
                        $entityManager = $this->getDoctrine()->getManager();
                        $event = new TrainingEvent();

                        $event = $this->addEventDefaults($event);

                        $event->setParticipantId($user->getId());
                        $event->setEventDate(new DateTime('August 3rd, 2021'));
                        $event->setTaskTitle('Breakfast with John');
                        $event->setStartTime(new DateTime('August 3rd, 2021 12:30pm'));
                        $event->setEndTime(new DateTime('August 3rd, 2021 1:30pm'));

                        $entityManager->persist($event);
                        $entityManager->flush();
                    }
                }

                if ($page->getModelId() === 7) {
                    //remove all events
                    $this->deleteEvents();

                    // check if event exists
                    $eventRepo = $doctrine->getRepository(TrainingEvent::class);
                    $event = $eventRepo->findOneBy(array('participantId' => $user->getId(), 'taskTitle' => 'Blood Donation Volunteer Shift', 'eventDate' => new DateTime('June 10th, 2021')));

                    if (!$event) {
                        $entityManager = $this->getDoctrine()->getManager();
                        $event = new TrainingEvent();

                        $event = $this->addEventDefaults($event);

                        $event->setParticipantId($user->getId());
                        $event->setEventDate(new DateTime('June 10th, 2021'));
                        $event->setTaskTitle('Blood Donation Volunteer Shift');
                        $event->setStartTime(new DateTime('June 10th, 2021 2:00pm'));
                        $event->setEndTime(new DateTime('June 10th, 2021 4:00pm'));

                        $entityManager->persist($event);
                        $entityManager->flush();
                    }
                }

                if ($page->getModelId() === 8) {
                    //remove all events
                    $this->deleteEvents();

                    // check if event exists
                    $eventRepo = $doctrine->getRepository(TrainingEvent::class);
                    $event = $eventRepo->findOneBy(array('participantId' => $user->getId(), 'taskTitle' => 'Homeless Shelter Volunteer Shift', 'eventDate' => new DateTime('June 10th, 2021')));

                    if (!$event) {
                        $entityManager = $this->getDoctrine()->getManager();
                        $event = new TrainingEvent();

                        $event = $this->addEventDefaults($event);

                        $event->setParticipantId($user->getId());
                        $event->setEventDate(new DateTime('June 10th, 2021'));
                        $event->setTaskTitle('Homeless Shelter Volunteer Shift');
                        $event->setStartTime(new DateTime('June 10th, 2021 1:00pm'));
                        $event->setEndTime(new DateTime('June 10th, 2021 3:00pm'));

                        $entityManager->persist($event);
                        $entityManager->flush();
                    }
                }

                if ($page->getModelId() === 9) {
                    //remove all events
                    $this->deleteEvents();

                    // Three events need to be added for steps 9 and 10

                    // Event 1
                    $eventRepo = $doctrine->getRepository(TrainingEvent::class);
                    $event = $eventRepo->findOneBy(array('participantId' => $user->getId(), 'taskTitle' => 'Laundry', 'eventDate' => new DateTime('June 10th, 2021')));

                    if (!$event) {
                        $entityManager = $this->getDoctrine()->getManager();
                        $event = new TrainingEvent();

                        $event = $this->addEventDefaults($event);

                        $event->setParticipantId($user->getId());
                        $event->setEventDate(new DateTime('June 10th, 2021'));
                        $event->setTaskTitle('Laundry');
                        $event->setNoSpecifiedTime(1);

                        $entityManager->persist($event);
                        $entityManager->flush();
                    }

                    // Event 2
                    $eventRepo = $doctrine->getRepository(TrainingEvent::class);
                    $event = $eventRepo->findOneBy(array('participantId' => $user->getId(), 'taskTitle' => 'Mail Letter to Sarah', 'eventDate' => new DateTime('June 9th, 2021')));

                    if (!$event) {
                        $entityManager = $this->getDoctrine()->getManager();
                        $event = new TrainingEvent();

                        $event = $this->addEventDefaults($event);

                        $event->setParticipantId($user->getId());
                        $event->setEventDate(new DateTime('June 9th, 2021'));
                        $event->setTaskTitle('Mail Letter to Sarah');
                        $event->setNoSpecifiedTime(1);

                        $entityManager->persist($event);
                        $entityManager->flush();
                    }

                    // Event 3
                    $eventRepo = $doctrine->getRepository(TrainingEvent::class);
                    $event = $eventRepo->findOneBy(array('participantId' => $user->getId(), 'taskTitle' => 'Bake Apple Pie', 'eventDate' => new DateTime('June 10th, 2021')));

                    if (!$event) {
                        $entityManager = $this->getDoctrine()->getManager();
                        $event = new TrainingEvent();

                        $event = $this->addEventDefaults($event);

                        $event->setParticipantId($user->getId());
                        $event->setEventDate(new DateTime('June 10th, 2021'));
                        $event->setTaskTitle('Bake Apple Pie');
                        $event->setStartTime(new DateTime('June 10th, 2021 5:00pm'));
                        $event->setEndTime(new DateTime('June 10th, 2021 6:00pm'));

                        $entityManager->persist($event);
                        $entityManager->flush();
                    }
                }

                if ($page->getModelId() === 10) {
                    //remove all events
                    $this->deleteEvents();

                    // Three events need to be added for steps 9 and 10

                    // Event 1
                    $eventRepo = $doctrine->getRepository(TrainingEvent::class);
                    $event = $eventRepo->findOneBy(array('participantId' => $user->getId(), 'taskTitle' => 'Empty Dishwasher', 'eventDate' => new DateTime('June 10th, 2021')));

                    if (!$event) {
                        $entityManager = $this->getDoctrine()->getManager();
                        $event = new TrainingEvent();

                        $event = $this->addEventDefaults($event);

                        $event->setParticipantId($user->getId());
                        $event->setEventDate(new DateTime('June 10th, 2021'));
                        $event->setTaskTitle('Empty Dishwasher');
                        $event->setNoSpecifiedTime(1);

                        $entityManager->persist($event);
                        $entityManager->flush();
                    }

                    // Event 2
                    $eventRepo = $doctrine->getRepository(TrainingEvent::class);
                    $event = $eventRepo->findOneBy(array('participantId' => $user->getId(), 'taskTitle' => 'Pick up prescription', 'eventDate' => new DateTime('June 9th, 2021')));

                    if (!$event) {
                        $entityManager = $this->getDoctrine()->getManager();
                        $event = new TrainingEvent();

                        $event = $this->addEventDefaults($event);

                        $event->setParticipantId($user->getId());
                        $event->setEventDate(new DateTime('June 9th, 2021'));
                        $event->setTaskTitle('Pick up prescription');
                        $event->setNoSpecifiedTime(1);

                        $entityManager->persist($event);
                        $entityManager->flush();
                    }

                    // Event 3
                    $eventRepo = $doctrine->getRepository(TrainingEvent::class);
                    $event = $eventRepo->findOneBy(array('participantId' => $user->getId(), 'taskTitle' => 'Bake cookies', 'eventDate' => new DateTime('June 10th, 2021')));

                    if (!$event) {
                        $entityManager = $this->getDoctrine()->getManager();
                        $event = new TrainingEvent();

                        $event = $this->addEventDefaults($event);

                        $event->setParticipantId($user->getId());
                        $event->setEventDate(new DateTime('June 10th, 2021'));
                        $event->setTaskTitle('Bake cookies');
                        $event->setStartTime(new DateTime('June 10th, 2021 4:00pm'));
                        $event->setEndTime(new DateTime('June 10th, 2021 6:00pm'));

                        $entityManager->persist($event);
                        $entityManager->flush();
                    }
                }

                if ($page->getModelId() === 11) {
                    // make sure there are no previous entries
                    $this->deleteEntriesByUserId();
                }

                if ($page->getModelId() === 12) {
                    // remove notes / folders created from previous skills quiz
                    $this->deleteEntriesByUserId();
                }

                if ($page->getModelId() === 13) {
                    $this->deleteEntriesByUserId();
                }

                if ($page->getModelId() === 14) {
                    $this->deleteEntriesByUserId();
                }

                if ($page->getModelId() === 15) {
                    $this->deleteEntriesByUserId();

                    // Need to add a folder
                    $entityManager = $this->getDoctrine()->getManager();
                    $folderToken = Uuid::guidv4();

                    $folder = new TrainingEntry();
                    $folder->setUser($user);
                    $folder->setEntryType(Entry::TYPE_FOLDER);
                    $folder->setTitle('Lawn Ideas');
                    $folder->setEntryToken($folderToken);
                    $folder->setFolderSetId(1);
                    $entityManager->persist($folder);

                    // Need to add some notes to the folder above
                    $note = new TrainingEntry();
                    $note->setUser($user);
                    $note->setTitle('Tree: Apple');
                    $note->setEntryToken(Uuid::guidv4());
                    $note->setFolderSetId(1);
                    $note->setFolderToken($folderToken);
                    $entityManager->persist($note);

                    $note = new TrainingEntry();
                    $note->setUser($user);
                    $note->setTitle('Tree: Pear');
                    $note->setEntryToken(Uuid::guidv4());
                    $note->setFolderSetId(1);
                    $note->setFolderToken($folderToken);
                    $entityManager->persist($note);

                    $note = new TrainingEntry();
                    $note->setUser($user);
                    $note->setTitle('Flower: Rose');
                    $note->setEntryToken(Uuid::guidv4());
                    $note->setFolderSetId(1);
                    $note->setFolderToken($folderToken);
                    $entityManager->persist($note);

                    $note = new TrainingEntry();
                    $note->setUser($user);
                    $note->setTitle('Decor: Garden Gnome');
                    $note->setEntryToken(Uuid::guidv4());
                    $note->setFolderSetId(1);
                    $note->setFolderToken($folderToken);
                    $entityManager->persist($note);

                    $entityManager->flush();
                }

                if ($page->getModelId() === 16) {
                    $this->deleteEntriesByUserId();

                    // Need to add a folder
                    $entityManager = $this->getDoctrine()->getManager();
                    $folderToken = Uuid::guidv4();

                    $folder = new TrainingEntry();
                    $folder->setUser($user);
                    $folder->setEntryType(Entry::TYPE_FOLDER);
                    $folder->setTitle('Holiday Gifts');
                    $folder->setEntryToken($folderToken);
                    $folder->setFolderSetId(1);
                    $entityManager->persist($folder);

                    // Need to add some notes to the folder above
                    $note = new TrainingEntry();
                    $note->setUser($user);
                    $note->setTitle('Pete: Nerf Gun');
                    $note->setEntryToken(Uuid::guidv4());
                    $note->setFolderSetId(1);
                    $note->setFolderToken($folderToken);
                    $entityManager->persist($note);

                    $note = new TrainingEntry();
                    $note->setUser($user);
                    $note->setTitle('Lori: Mittens');
                    $note->setEntryToken(Uuid::guidv4());
                    $note->setFolderSetId(1);
                    $note->setFolderToken($folderToken);
                    $entityManager->persist($note);

                    $note = new TrainingEntry();
                    $note->setUser($user);
                    $note->setTitle('Lori: Scarf');
                    $note->setEntryToken(Uuid::guidv4());
                    $note->setFolderSetId(1);
                    $note->setFolderToken($folderToken);
                    $entityManager->persist($note);

                    $note = new TrainingEntry();
                    $note->setUser($user);
                    $note->setTitle('Taylor: Basketball');
                    $note->setEntryToken(Uuid::guidv4());
                    $note->setFolderSetId(1);
                    $note->setFolderToken($folderToken);
                    $entityManager->persist($note);

                    $entityManager->flush();
                }

	            if ($page->getModelId() === 17) {
		            $this->deleteEntriesByUserId();

		            // Need to add a folder
		            $entityManager = $this->getDoctrine()->getManager();
		            $folderToken = Uuid::guidv4();

		            $folder = new TrainingEntry();
		            $folder->setUser($user);
		            $folder->setEntryType(Entry::TYPE_FOLDER);
		            $folder->setTitle('Cookie Recipes');
		            $folder->setEntryToken(Uuid::guidv4());
		            $folder->setFolderSetId(1);
		            $entityManager->persist($folder);

		            $folder = new TrainingEntry();
		            $folder->setUser($user);
		            $folder->setEntryType(Entry::TYPE_FOLDER);
		            $folder->setTitle('Errands');
		            $folder->setEntryToken($folderToken);
		            $folder->setFolderSetId(1);
		            $entityManager->persist($folder);

		            // Need to add some notes to the folder above
		            $note = new TrainingEntry();
		            $note->setUser($user);
		            $note->setTitle('Chocolate Chip Cookies');
		            $note->setEntryToken(Uuid::guidv4());
		            $note->setFolderSetId(1);
		            $note->setFolderToken($folderToken);
		            $entityManager->persist($note);

		            $note = new TrainingEntry();
		            $note->setUser($user);
		            $note->setTitle('Post Office Trip');
		            $note->setEntryToken(Uuid::guidv4());
		            $note->setFolderSetId(1);
		            $note->setFolderToken($folderToken);
		            $entityManager->persist($note);

		            $entityManager->flush();
	            }

	            if ($page->getModelId() === 18) {
		            $this->deleteEntriesByUserId();

		            // Need to add a folder
		            $entityManager = $this->getDoctrine()->getManager();
		            $folderToken = Uuid::guidv4();

		            $folder = new TrainingEntry();
		            $folder->setUser($user);
		            $folder->setEntryType(Entry::TYPE_FOLDER);
		            $folder->setTitle('Cookie Recipes');
		            $folder->setEntryToken(Uuid::guidv4());
		            $folder->setFolderSetId(1);
		            $entityManager->persist($folder);

		            $folder = new TrainingEntry();
		            $folder->setUser($user);
		            $folder->setEntryType(Entry::TYPE_FOLDER);
		            $folder->setTitle('Errands');
		            $folder->setEntryToken($folderToken);
		            $folder->setFolderSetId(1);
		            $entityManager->persist($folder);

		            // Need to add some notes to the folder above
		            $note = new TrainingEntry();
		            $note->setUser($user);
		            $note->setTitle('Ginger Snap Cookies');
		            $note->setEntryToken(Uuid::guidv4());
		            $note->setFolderSetId(1);
		            $note->setFolderToken($folderToken);
		            $entityManager->persist($note);

		            $note = new TrainingEntry();
		            $note->setUser($user);
		            $note->setTitle('Tree Farm');
		            $note->setEntryToken(Uuid::guidv4());
		            $note->setFolderSetId(1);
		            $note->setFolderToken($folderToken);
		            $entityManager->persist($note);

		            $entityManager->flush();
	            }

                if ($page->getModelId() === 19 || $page->getModelId() === 20 || $page->getModelId() === 21 || $page->getModelId() === 22) {
                    $this->deleteEventsByUserId();
                    $this->deleteEntriesByUserId();
                }

	            if ($page->getModelId() === 23) {
		            $this->deleteEventsByUserId();

		            $entityManager = $this->getDoctrine()->getManager();
		            $event = new TrainingEvent();

		            $event = $this->addEventDefaults($event);

		            $event->setParticipantId($user->getId());
		            $event->setEventDate(new DateTime('June 10th, 2021'));
		            $event->setTaskTitle('Blood Pressure');
		            $event->setTaskDescription('Measure and record blood pressure');
		            $event->setStartTime(new DateTime('June 10th, 2021 8:00am'));
		            $event->setEndTime(new DateTime('June 10th, 2021 8:15am'));
		            $event->setReminderAtEvent(1);

		            $entityManager->persist($event);
		            $entityManager->flush();
	            }

                if ($page->getModelId() === 24) {
                    $this->deleteEventsByUserId();

                    $entityManager = $this->getDoctrine()->getManager();
                    $event = new TrainingEvent();

                    $event = $this->addEventDefaults($event);

                    $event->setParticipantId($user->getId());
                    $event->setEventDate(new DateTime('June 10th, 2021'));
                    $event->setTaskTitle('Weight');
                    $event->setTaskDescription('Measure and record weight');
                    $event->setStartTime(new DateTime('June 10th, 2021 8:00am'));
                    $event->setEndTime(new DateTime('June 10th, 2021 8:15am'));
                    $event->setReminderAtEvent(1);

                    $entityManager->persist($event);
                    $entityManager->flush();
                }

	            if ($page->getModelId() === 25) {
		            $this->deleteEventsByUserId();

		            $entityManager = $this->getDoctrine()->getManager();

		            $event = new TrainingEvent();
		            $event = $this->addEventDefaults($event);
		            $event->setParticipantId($user->getId());
		            $event->setEventDate(new DateTime('June 10th, 2021'));
		            $event->setTaskTitle('Morning Medications');
		            $event->setStartTime(new DateTime('June 10th, 2021 7:00am'));
		            $event->setEndTime(new DateTime('June 10th, 2021 7:15am'));
		            $event->setReminderAtEvent(1);

		            $entityManager->persist($event);

		            $event2 = new TrainingEvent();
		            $event2 = $this->addEventDefaults($event2);
		            $event2->setParticipantId($user->getId());
		            $event2->setEventDate(new DateTime('June 10th, 2021'));
		            $event2->setTaskTitle('Walk to Library');
		            $event2->setStartTime(new DateTime('June 10th, 2021 12:30pm'));
		            $event2->setEndTime(new DateTime('June 10th, 2021 1:15pm'));
		            $event2->setReminderAtEvent(1);

		            $entityManager->persist($event2);

		            $event3 = new TrainingEvent();
		            $event3 = $this->addEventDefaults($event3);
		            $event3->setParticipantId($user->getId());
		            $event3->setEventDate(new DateTime('June 10th, 2021'));
		            $event3->setTaskTitle('Gratitude Journal');
		            $event3->setStartTime(new DateTime('June 10th, 2021 2:00pm'));
		            $event3->setEndTime(new DateTime('June 10th, 2021 2:30pm'));
		            $event3->setReminderAtEvent(1);

		            $entityManager->persist($event3);

		            $entityManager->flush();
	            }

	            if ($page->getModelId() === 26) {
		            $this->deleteEventsByUserId();

		            $entityManager = $this->getDoctrine()->getManager();

		            $event = new TrainingEvent();
		            $event = $this->addEventDefaults($event);
		            $event->setParticipantId($user->getId());
		            $event->setEventDate(new DateTime('June 10th, 2021'));
		            $event->setTaskTitle('Morning Medications');
		            $event->setStartTime(new DateTime('June 10th, 2021 7:00am'));
		            $event->setEndTime(new DateTime('June 10th, 2021 7:15am'));
		            $event->setReminderAtEvent(1);

		            $entityManager->persist($event);

		            $event2 = new TrainingEvent();
		            $event2 = $this->addEventDefaults($event2);
		            $event2->setParticipantId($user->getId());
		            $event2->setEventDate(new DateTime('June 10th, 2021'));
		            $event2->setTaskTitle('Blood Pressure Reading');
		            $event2->setStartTime(new DateTime('June 10th, 2021 12:30pm'));
		            $event2->setEndTime(new DateTime('June 10th, 2021 1:15pm'));
		            $event2->setReminderAtEvent(1);

		            $entityManager->persist($event2);

		            $event3 = new TrainingEvent();
		            $event3 = $this->addEventDefaults($event3);
		            $event3->setParticipantId($user->getId());
		            $event3->setEventDate(new DateTime('June 10th, 2021'));
		            $event3->setTaskTitle('Gratitude Journal');
		            $event3->setStartTime(new DateTime('June 10th, 2021 2:00pm'));
		            $event3->setEndTime(new DateTime('June 10th, 2021 2:30pm'));
		            $event3->setReminderAtEvent(1);

		            $entityManager->persist($event3);

		            $entityManager->flush();
	            }


            } // end skills quiz check

            // need to make sure the last events created by skills quizzes are removed
            if ($page->getId() === 144 || $page->getId() === 43 || $page->getId() === 245 || $page->getId() === 435 || $page->getId() === 531) {
                $this->deleteEvents();
                $this->deleteEntriesByUserId();
            }

			return $this->render("pages/$template", array(
				'page'      => $page,
				'user'      => $user,
				'model'     => $model,
				'doctrine'  => $doctrine,
				'example'   => $example,
			));

		} else {
			//@todo - reroute somewhere

			throw new \Exception("Invalid Page ID");
		}
	}

    /**
     * @param TrainingEvent $event
     * @return TrainingEvent
     * @throws \Exception
     */
    private function addEventDefaults(TrainingEvent $event)
    {
        $event->setEventToken('');
        $event->setAction('create');
        $event->set_timestamp_local(new DateTime());
        $event->set_timestamp_utcoffset('UTCo');
        $event->setEventType('');
        $event->setEventDate(new DateTime());
        $event->setNoSpecifiedTime(0);
        $event->setStartTime(NULL);
        $event->setEndTime(NULL);
        $event->setTaskTitle('');
        $event->setTaskDescription('');
        $event->setPriority(0);
        $event->setReminderPriorSixth(0);
        $event->setReminderPriorQuarter(0);
        $event->setReminderPriorHalf(0);
        $event->setReminderPriorWhole(0);
        $event->setReminderAtEvent(0);
        $event->setCompleted(0);
        $event->setRecurring(0);
        $event->setRecurringStartDate(NULL);
        $event->setRecurringEndDate(NULL);
        $event->setRecurringFrequency('');
        $event->setRecurringSunday(0);
        $event->setRecurringMonday(0);
        $event->setRecurringTuesday(0);
        $event->setRecurringWednesday(0);
        $event->setRecurringThursday(0);
        $event->setRecurringFriday(0);
        $event->setRecurringSaturday(0);
        $event->setRecurringHide(0);
        $event->setIsHealthTrack(0);

        return $event;
    }

    /**
     * Function for removing all of the skills quiz events
     *
     * @throws \Exception
     */
    private function deleteEvents()
    {
        $this->deleteHelper('Lunch with Mary', new DateTime('July 3rd, 2021'));
        $this->deleteHelper('Breakfast with John', new DateTime('August 3rd, 2021'));
        $this->deleteHelper('Blood Donation Volunteer Shift', new DateTime('June 10th, 2021'));
        $this->deleteHelper('Homeless Shelter Volunteer Shift', new DateTime('June 10th, 2021'));
        $this->deleteHelper('Laundry', new DateTime('June 10th, 2021'));
        $this->deleteHelper('Mail Letter to Sarah', new DateTime('June 10th, 2021'));
        $this->deleteHelper('Mail Letter to Sarah', new DateTime('June 9th, 2021'));
        $this->deleteHelper('Bake Apple Pie', new DateTime('June 10th, 2021'));
        $this->deleteHelper('Empty Dishwasher', new DateTime('June 10th, 2021'));
        $this->deleteHelper('Pick up prescription', new DateTime('June 9th, 2021'));
        $this->deleteHelper('Pick up prescription', new DateTime('June 10th, 2021'));
        $this->deleteHelper('Bake cookies', new DateTime('June 10th, 2021'));

    }

    private function deleteHelper($title, $dateTime)
    {
        $doctrine = $this->getDoctrine();
        $entityManager = $this->getDoctrine()->getManager();
        $user = $this->getUser();

        $eventRepo = $doctrine->getRepository(TrainingEvent::class);
        $event = $eventRepo->findOneBy(array('participantId' => $user->getId(), 'taskTitle' => $title, 'eventDate' => $dateTime));
        if ($event) {
            $entityManager->remove($event);
        }

        $entityManager->flush();
    }

    private function deleteEntriesByUserId()
    {
        $doctrine = $this->getDoctrine();
        $entityManager = $this->getDoctrine()->getManager();
        $user = $this->getUser();

        $entryRepo = $doctrine->getRepository(TrainingEntry::class);
        $entries = $entryRepo->findBy(array('user' => $user));

        foreach ($entries as $entry)
        {
            $entityManager->remove($entry);
        }

        $entityManager->flush();
    }

	/**
	 * Function for removing all of a users events
	 */
	private function deleteEventsByUserId()
	{
		$doctrine = $this->getDoctrine();
		$entityManager = $this->getDoctrine()->getManager();
		$user = $this->getUser();

		$eventRepo = $doctrine->getRepository(TrainingEvent::class);
		$events = $eventRepo->findBy(array('participantId' => $user->getId()));

		foreach ($events as $event)
		{
			$entityManager->remove($event);
		}

		$entityManager->flush();
	}

}