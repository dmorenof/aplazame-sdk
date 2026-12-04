<?php

declare(strict_types=1);

namespace AplazameSDK\Collections\CampaignList;

/** @extends \SDKGenerator\Runtime\TypedArray<\AplazameSDK\DTOs\Campaign> */
final class ResultsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \AplazameSDK\DTOs\Campaign::class;
}
