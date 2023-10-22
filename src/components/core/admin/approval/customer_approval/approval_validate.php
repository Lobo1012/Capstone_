<?php

declare(strict_types=1);

/**
 * Validate all approval input.
 * 
 * @param string $organization The organization input.
 * @param string $description The description input.
 *
 * @return string An error messages for each input.
 */
function approvalValidate(object $pdo, int $customer_id, string $organization, string $description): string {
    if ($inputs_error = validateApprovalEmptyFields($organization, $description)) {
        return $inputs_error;
    } elseif ($oragnization_error = validateApprovalOrganization($organization)) {
        return $oragnization_error;
    } elseif ($description_error = validateApprovaldescription($description)) {
        return $description_error;
    }
    return '';
}

/**
 * Validate input fields.
 * 
 * @param string $organization The organization input.
 * @param string $description The description input.
 *
 * @return string An error message if there is an empty inputs, otherwise empty string.
 */
function validateApprovalEmptyFields(string $organization, string $description): string {
    if (empty($organization) || empty($description)) {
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
 * Validate the description.
 * 
 * @param string $description The description input.
 * 
 * @return string Returns an error message if the description is invalid, otherwise empty string.
 */
function validateApprovaldescription(string $description): string {
    if (strlen($description) < 4) {
        return 'description is too short!';
    } elseif (strlen($description) > 200) {
        return 'description is too long!';
    }
    return '';
}

function hasCustomerMadeRequestInPast24Hours($pdo, $customerId) {
    // Get the current timestamp.
    $currentTimestamp = time();
  
    // Get the timestamp of the customer's last request.
    $sql = 'SELECT last_request_timestamp FROM customers WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(1, $customerId);
    $stmt->execute();
    $lastRequestTimestamp = $stmt->fetchColumn();
  
    // If the customer's last request was in the past 24 hours, return `true`. Otherwise, return `false`.
    if ($currentTimestamp - $lastRequestTimestamp < 24 * 60 * 60) {
      return true;
    } else {
      return false;
    }
  }