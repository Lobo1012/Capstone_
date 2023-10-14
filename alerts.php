// alerts sweetalert2 //

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Question Mark //
Swal.fire({
    icon: 'question',
    title: 'Question??...',
    text: '??',
})


// Error //
Swal.fire({
    icon: 'error',
    title: 'Oops...',
    text: 'Something went wrong!',
})

// Success //
Swal.fire({
    icon: 'success',
    title: 'Nice',
    text: 'Succesfully passed!',
})

// Info //
Swal.fire({
    icon: 'info',
    title: 'info',
    text: 'iii',
})

// Warning //
Swal.fire({
    icon: 'warning',
    title: 'Do you want to proceed?',
    text: '!!!',
})

</script>
// add alerts in php example  //
echo "
<script>
    Swal.fire({
        icon: 'success',
        title: 'Login Successful',
        text: 'Welcome!',
        showConfirmButton: true,
    }).then(function () {
        window.location.href = 'home.php';
    });
</script>";
exit;
} else {
echo "
<script>
    Swal.fire({
        icon: 'error',
        title: 'Login Failed',
        text: 'Your id or password do not match',
        showConfirmButton: true,
    }).then(function () {
        window.location.href = 'index.php';
    });
</script>";
exit;


// Additional config in sweetalert2 this is not actually all config //?

showCancelButton: true,
confirmButtonText: 'Cool'
showConfirmButton: true,





// Sessions bootstrap //

// Danger Session //
<div class='alert alert-danger alert-dismissible'>
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
    <h5><i class='bi bi-ban'></i> Alert!</h5>
    Danger alert preview. This alert is dismissable. A wonderful serenity has taken possession of my
    entire
    soul, like these sweet mornings of spring which I enjoy with my whole heart.
</div>

// Info Session //
<div class='alert alert-info alert-dismissible'>
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
    <h5><i class='bi bi-info'></i> Alert!</h5>
    Info alert preview. This alert is dismissable.
</div>

// Warning Session //
<div class='alert alert-warning alert-dismissible'>
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
    <h5><i class='bi bi-exclamation-triangle-fill'></i> Alert!</h5>
    Warning alert preview. This alert is dismissable.
</div>

// Success Session //
<div class='alert alert-success alert-dismissible'>
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
    <h5><i class='bi bi-check2'></i> Alert!</h5>
    Success alert preview. This alert is dismissable.
</div>



// add session in php example //

<?php

// Error //
if (isset($_SESSION['error'])) {
    echo "
    <div class='alert alert-danger alert-dismissible'>
        <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
            <h5><i class='bi bi-ban'></i> Error!</h5>
            " . $_SESSION['error'] . "
            </div>
        ";
    unset($_SESSION['error']);
}

// Success //
if (isset($_SESSION['success'])) {
    echo "
    <div class='alert alert-success alert-dismissible'>
        <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
            <h5><i class='bi bi-check2'></i> Success!</h5>
                " . $_SESSION['success'] . "
            </div>
        ";
    unset($_SESSION['success']);
}
?>

// Toast Alert //
<script>

// Success //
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
    title: 'Signed in successfully'
})

// Failed //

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
    icon: 'error',
    title: 'error adding data'
})

// Info //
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
    icon: 'info',
    title: '!!!'
})


// Warning //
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
    icon: 'warning',
    title: 'conflict data'
})

// Question //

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
    icon: 'question',
    title: '??'
})
</script>




// how to apply this toast in php? // example code // new update //

echo "
<script>
    const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,  // 3secs // or 3000ms //
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
})

Toast.fire({
    icon: 'success',
    title: 'Signed in successfully'
})
</script>";
exit;

} else {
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
    icon: 'error',
    title: 'error adding data'
})
</script>";
exit;
