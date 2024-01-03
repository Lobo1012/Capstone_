<?php

// Login Success
if (isset($_SESSION['login-success'])) {
  echo "<script>
      Swal.fire({
        icon: 'success',
        title: '{$_SESSION['login-success']}',
        showConfirmButton: true
      });
    </script>";

  unset($_SESSION['login-success']);
}

// Login Error
if (isset($_SESSION['login-error'])) {
  echo "<script>
      Swal.fire({
        icon: 'error',
        title: '{$_SESSION['login-error']}',
        showConfirmButton: true
      });
    </script>";

  unset($_SESSION['login-error']);
}

// Register Success
if (isset($_SESSION['register-success'])) {
  echo "<script>
      Swal.fire({
        icon: 'success',
        title: '{$_SESSION['register-success']}',
        showConfirmButton: true
      });
    </script>";

  unset($_SESSION['register-success']);
}

// Register Error
if (isset($_SESSION['register-error'])) {
  echo "<script>
      Swal.fire({
        icon: 'error',
        title: '{$_SESSION['register-error']}',
        showConfirmButton: true
      });
    </script>";

  unset($_SESSION['register-error']);
}

// Datatable Success
if (isset($_SESSION['data_success'])) {
  echo "<script>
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
  </script>";

  unset($_SESSION['data_success']);
}

// Datatable Error
if (isset($_SESSION['data_error'])) {
  echo "<script>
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
  </script>";

  unset($_SESSION['data_error']);
}

// Success Message
if (isset($_SESSION['reference_success'])) {
  echo "<script>
      Swal.fire({
        icon: 'success',
        title: '{$_SESSION['reference_success']}',
        showConfirmButton: true
      });
    </script>";

  unset($_SESSION['reference_success']);
}

// Error Message
if (isset($_SESSION['reference_error'])) {
  echo "<script>
      Swal.fire({
        icon: 'error',
        title: '{$_SESSION['reference_error']}',
        showConfirmButton: true
      });
    </script>";

  unset($_SESSION['reference_error']);
}