// alert message hide in 5 seconds
const alertMessage = document.querySelector(".alert_message");

if (alertMessage) {
  setTimeout(() => {
    alertMessage.style.display = "none";
  }, 3000);
}
