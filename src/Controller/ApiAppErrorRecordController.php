<?php

namespace App\Controller;

use App\Form\ApiAppErrorRecordsFormType;
use App\Form\Model\CreateAppErrorRecordModel;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class ApiAppErrorRecordController
 * @package App\Controller
 */
class ApiAppErrorRecordController extends BaseApiController
{
    /**
     *  Store multiple AppErrorRecord.
     *  Expected JSON format:
     *  {
     *   user: {
     *     "participantId": <int>,
     *     "token": <string>
     *   },
     *   items: [
     *     { // AppErrorRecord
     *       "createdAt":  <string: 2021-12-16 14:42:09>
     *       "utcOffset": <string: "-0800">
     *       "title": <string>
     *       "message": <string>
     *       "userId": <int> // who the error happened to, might be different from participantId, but unlikely
     *     }
     *   ]
     *  }
     *
     *  Returns
     *  * 201 - success, created.
     *  * 4xx - error.
     *
     * @Route("/api/error-records", name="api_create_error_records", methods={"POST"})
     */
    public function create(
        Request $request,
        EntityManagerInterface $manager,
        UserRepository $userRepository)
    {
        $data = $this->getJsonBody($request);
        $user = $this->getUserFromBody($userRepository, $data);
        $this->requireJsonKeys($data, ['items']);

        $form = $this->createForm(
            ApiAppErrorRecordsFormType::class,
            null,
            [
                'csrf_protection' => false,
                'allow_extra_fields' => true
            ]
        );

        /** @var CreateAppErrorRecordModel[] $errorRecords */
        $errorRecords = $this->getFormData($form, $data)['items'];
        foreach($errorRecords as $errorRecord) {
            $appUser = $userRepository->find($errorRecord->getUserId());
            if (null !== $appUser) {
                $manager->persist($errorRecord->toEntity($appUser));
            }
        }

        $manager->flush();

        return $this->json([], Response::HTTP_CREATED);
    }
}