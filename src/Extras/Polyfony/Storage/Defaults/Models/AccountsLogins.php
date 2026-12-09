<?php
/**
 * personal Website for Video files.
 */

namespace Models;

class AccountsLogins extends \Polyfony\Entity
{
    public const HAS_FAILED    = [
        0 => 'No',
        1 => 'Yes',
    ];

    public const HAS_SUCCEEDED = [
        0 => 'No',
        1 => 'Yes',
    ];

    public const VALIDATORS    = [
        'has_failed'		     => self::HAS_FAILED,
        'has_succeeded'		  => self::HAS_SUCCEEDED,
        'originating_from'	=> \FILTER_VALIDATE_IP,
    ];
}
