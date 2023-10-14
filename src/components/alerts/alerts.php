<?php

if (isset($_SESSION['error'])) {
  echo <<<HTML
    <div class='alert alert-danger alert-dismissible pull-right'>
      <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
      <span>{$_SESSION['error']}</span>
    </div>
  HTML;

  unset($_SESSION['error']);
}

if (isset($_SESSION['success'])) {
  echo <<<HTML
    <div class='alert alert-success alert-dismissible pull-right'>
      <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
      <span>{$_SESSION['success']}</span>
    </div>
  HTML;

  unset($_SESSION['success']);
}