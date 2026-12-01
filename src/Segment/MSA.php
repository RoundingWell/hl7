<?php

declare(strict_types=1);

namespace RoundingWell\HL7\Segment;

use RoundingWell\HL7\AbstractSegment;
use RoundingWell\HL7\DataType\CWE;
use RoundingWell\HL7\DataType\ID;
use RoundingWell\HL7\DataType\NM;
use RoundingWell\HL7\DataType\ST;
use RoundingWell\HL7\TypeDefinition;

/**
 * Message Acknowledgment Segment
 */
final class MSA extends AbstractSegment
{
    public function __construct()
    {
        $this->add(
            new TypeDefinition('Acknowledgment Code', ID::class, args: ['table' => 8], isRequired: true, maxReps: 1),
        );
        $this->add(new TypeDefinition('Message Control ID', ST::class, isRequired: true, maxReps: 1));
        $this->add(new TypeDefinition('Text Message', ST::class, maxReps: 1));
        $this->add(new TypeDefinition('Expected Sequence Number', NM::class, maxReps: 1));
        $this->add(new TypeDefinition('Delayed Acknowledgment Type', ID::class, args: ['table' => 102], maxReps: 1));
        $this->add(new TypeDefinition('Error Condition', CWE::class, maxReps: 1));
        $this->add(new TypeDefinition('Message Waiting Number', NM::class, maxReps: 1));
        $this->add(new TypeDefinition('Message Waiting Priority', ID::class, args: ['table' => 520], maxReps: 1));
    }

    /**
     * MSA.1 Acknowledgment Code
     */
    public function getAcknowledgmentCode(): ID
    {
        return $this->getFieldRepetition(1, 0);
    }

    /**
     * MSA.2 Message Control ID
     */
    public function getMessageControlId(): ST
    {
        return $this->getFieldRepetition(2, 0);
    }

    /**
     * MSA.3 Text Message
     */
    public function getTextMessage(): ST
    {
        return $this->getFieldRepetition(3, 0);
    }

    /**
     * MSA.4 Expected Sequence Number
     */
    public function getExpectedSequenceNumber(): NM
    {
        return $this->getFieldRepetition(4, 0);
    }

    /**
     * MSA.5 Delayed Acknowledgment Type
     */
    public function getDelayedAcknowledgmentType(): ID
    {
        return $this->getFieldRepetition(5, 0);
    }

    /**
     * MSA.6 Error Condition
     */
    public function getErrorCondition(): CWE
    {
        return $this->getFieldRepetition(6, 0);
    }

    /**
     * MSA.7 Message Waiting Number
     */
    public function getMessageWaitingNumber(): NM
    {
        return $this->getFieldRepetition(7, 0);
    }

    /**
     * MSA.8 Message Waiting Priority
     */
    public function getMessageWaitingPriority(): ID
    {
        return $this->getFieldRepetition(8, 0);
    }
}
