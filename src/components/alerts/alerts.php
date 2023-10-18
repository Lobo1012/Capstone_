<?php

require_once __DIR__ . '/../scripts/scripts.php';


// Login Success //
if (isset($_SESSION['success'])) {
  echo "
  <script>
    Swal.fire({
        icon: 'success',
        title: '{$_SESSION['success']}',
        text: 'Welcome!',
        showConfirmButton: true,
    });
</script>
  ";

  unset($_SESSION['success']);
}
?>

<?php

// Wrong Password //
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

// register error //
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

// register success // 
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

// Datatables success //

if (isset($_SESSION['data_success'])) {
  echo "
<script>
    const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 2500,
      timerProgressBar: true,
      didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
      }
    })

    Toast.fire({
      icon: 'success',
      title: '{$_SESSION['data_success']}'
    })
  </script>
  ";
  unset($_SESSION['data_success']);
}
?>


<?php

// Datatables error //

if (isset($_SESSION['data_error'])) {
  echo "
<script>
    const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 2500,
      timerProgressBar: true,
      didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
      }
    })

    Toast.fire({
      icon: 'error',
      title: '{$_SESSION['data_error']}'
    })
  </script>
  ";
  unset($_SESSION['data_error']);
}
?>

