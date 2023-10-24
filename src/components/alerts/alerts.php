<?php

require_once __DIR__ . '/../scripts/scripts.php';

// Login Success
if (isset($_SESSION['login-success'])) {
  echo <<<HTML
    <script>
      Swal.fire({
        icon: 'success',
        title: '{$_SESSION['login-success']}',
        showConfirmButton: true
      });
    </script>
  HTML;

  unset($_SESSION['login-success']);
}

// Login Error
if (isset($_SESSION['login-error'])) {
  echo <<<HTML
    <script>
      Swal.fire({
        icon: 'error',
        title: '{$_SESSION['login-error']}',
        showConfirmButton: true
      });
    </script>
  HTML;

  unset($_SESSION['login-error']);
}

// Register Success
if (isset($_SESSION['register-success'])) {
  echo <<<HTML
    <script>
      Swal.fire({
        icon: 'success',
        title: '{$_SESSION['register-success']}',
        showConfirmButton: true
      });
    </script>
  HTML;

  unset($_SESSION['register-success']);
}

// Register Error
if (isset($_SESSION['register-error'])) {
  echo <<<HTML
    <script>
      Swal.fire({
        icon: 'error',
        title: '{$_SESSION['register-error']}',
        showConfirmButton: true
      });
    </script>
  HTML;

  unset($_SESSION['register-error']);
}

// Datatable Success
if (isset($_SESSION['data_success'])) {
  echo <<<HTML
    <script>
      const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 2500,
      timerProgressBar: true,
      didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer),
        toast.addEventListener('mouseleave', Swal.resumeTimer)
      }
    });

    Toast.fire({
      icon: 'success',
      title: '{$_SESSION['data_success']}'
    })
  </script>
  HTML;

  unset($_SESSION['data_success']);
}

// Datatable Error
if (isset($_SESSION['data_error'])) {
  echo <<<HTML
    <script>
      const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 2500,
      timerProgressBar: true,
      didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer),
        toast.addEventListener('mouseleave', Swal.resumeTimer)
      }
    });

    Toast.fire({
      icon: 'error',
      title: '{$_SESSION['data_error']}'
    })
  </script>
  HTML;

  unset($_SESSION['data_error']);
}