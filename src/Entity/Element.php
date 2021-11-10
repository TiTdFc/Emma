<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 8/19/21
 * Time: 1:06 PM
 */

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Element
 *
 * @ORM\Table(name="elements")
 * @ORM\Entity
 */
class Element
{
    const CONTEXT_MILESTONE_ALERT = 'milestoneAlert';

	/**
     * @var int|null
     *
	 * @ORM\Column(name="elementId", type="integer", nullable=false)
	 * @ORM\Id
	 * @ORM\GeneratedValue(strategy="IDENTITY")
	 */
	private $elementId;

	/**
     * @var string|null
     *
	 * @ORM\Column(name="elementType", type="string", nullable=true)
	 */
	private $elementType;

	/**
     * @var string
     *
	 * @ORM\Column(name="context1", type="string", nullable=true)
	 */
	private $context1;

	/**
     * @var string
     *
	 * @ORM\Column(name="context2", type="string", nullable=true)
	 */
	private $context2;

	/**
     * @var string
     *
	 * @ORM\Column(name="context3", type="string", nullable=true)
	 */
	private $context3;

    /**
     * @var string
     *
     * @ORM\Column(name="tableName", type="string", nullable=true)
     */
    private $tableName;

    /**
     * @var Event[]|Collection
     *
     * @ORM\OneToMany(targetEntity=Interaction::class, mappedBy="element")
     */
    private $interactions;

    public function __construct(string $elementType)
    {
        $this->elementType = $elementType;
        $this->context1 = null;
        $this->context2 = null;
        $this->context3 = null;
        $this->tableName = null;
        $this->interactions = new ArrayCollection();
    }

	public function getElementId(): ?int {
		return $this->elementId;
	}

	public function setElementId(int $elementId ): self {
		$this->elementId = $elementId;

        return $this;
	}

	public function getElementType(): string {
		return $this->elementType;
	}

	public function setElementType(string $elementType): self {
		$this->elementType = $elementType;

        return $this;
	}

	public function getAllContext(): string
    {
        return $this->context1 . ":" . $this->context2 . ":" . $this->context3;
    }

	public function getContext1(): string {
		return $this->context1;
	}

	public function setContext1(string $context1): self {
		$this->context1 = $context1;

        return $this;
	}

	public function getContext2(): string {
		return $this->context2;
	}

	public function setContext2(string $context2 ): self {
		$this->context2 = $context2;

        return $this;
	}

	public function getContext3(): string {
		return $this->context3;
	}

	public function setContext3(string $context3): self {
		$this->context3 = $context3;
        return $this;
	}

    /**
     * @return Event[]|Collection
     */
    public function getInteractions()
    {
        return $this->interactions;
    }

    public function getTableName(): string
    {
        return $this->tableName;
    }

    public function setTableName(string $tableName): self
    {
        $this->tableName = $tableName;
        return $this;
    }
}