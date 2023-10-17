<!-- Load sweetalert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.5/dist/sweetalert2.all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.5/dist/sweetalert2.min.css"></script>

<?php
if (isset($_SESSION['success'])) {
  echo "
  <script>
    const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,
      didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
      }
    })

    Toast.fire({
      icon: 'success',
      title: '{$_SESSION['success']}'
    })
  </script>
  ";

  unset($_SESSION['success']);
}
?>

<?php
if (isset($_SESSION['error'])) {
  echo "
  <script>
    Swal.fire({
        icon: 'error',
        title: 'Process Failed!',
        text: '{$_SESSION['error']}',
        showConfirmButton: true,
    });
</script>
  ";

  unset($_SESSION['error']);
}
?>

<?php
if (isset($_SESSION['register-error'])) {
  echo "
  <script>
    Swal.fire({
        icon: 'error',
        title: 'Register Failed',
        text: '{$_SESSION['register-error']}',
        showConfirmButton: true,
    });
</script>
  ";

  unset($_SESSION['register-error']);
}
?>

<?php
if (isset($_SESSION['register-success'])) {
  echo "
  <script>
    Swal.fire({
        icon: 'success',
        title: '{$_SESSION['register-success']}',
        showConfirmButton: true,
    });
</script>
  ";

  unset($_SESSION['register-success']);
}
?>

<?php
if (isset($_SESSION['login-error'])) {
  echo "
  <script>
    Swal.fire({
        icon: 'error',
        title: 'Login Failed!',
        text: '{$_SESSION['login-error']}',
        showConfirmButton: true,
    });
</script>
  ";

  unset($_SESSION['login-error']);
}
?>

