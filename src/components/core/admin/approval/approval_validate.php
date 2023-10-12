<?php

declare(strict_types=1);

/**
 * Validate all approval input.
 * 
 * @param string $organization The organization input.
 * @param string $purpose The purpose input.
 *
 * @return string An error messages for each input.
 */
function approvalValidate(string $organization, string $purpose): string {
    if ($inputs_error = validateApprovalEmptyFields($organization, $purpose)) {
        return $inputs_error;
    } elseif ($oragnization_error = validateApprovalOrganization($organization)) {
        return $oragnization_error;
    } elseif ($purpose_error = validateApprovalPurpose($purpose)) {
        return $purpose_error;
    }
    return '';
}

/**
 * Validate input fields.
 * 
 * @param string $organization The organization input.
 * @param string $purpose The purpose input.
 *
 * @return string An error message if there is an empty inputs, otherwise empty string.
 */
function validateApprovalEmptyFields(string $organization, string $purpose): string {
    if (empty($organization) || empty($purpose)) {
        return 'Fill all input fields!';
    }
    return '';
}

/** 
 * Validate the organization input.
 * 
 * @param string $organization The organization input.
 * 
 * @return string Returns an error message if the organization is invalid, otherwise empty string.
 */
function validateApprovalOrganization(string $organization): string {
    if (strlen($organization) < 4) {
        return 'Organization is too short!';
    } elseif (strlen($organization) > 50) {
        return 'Organization is too long!';
    }
    return '';
}

/**
 * Validate the purpose.
 * 
 * @param string $purpose The purpose input.
 * 
 * @return string Returns an error message if the purpose is invalid, otherwise empty string.
 */
function validateApprovalPurpose(string $purpose): string {
    if (strlen($purpose) < 4) {
        return 'Purpose is too short!';
    } elseif (strlen($purpose) > 200) {
        return 'Purpose is too long!';
    }
    return '';
}