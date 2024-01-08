const durationSelect = document.getElementById("duration");
const venuePriceInput = document.getElementById("venue_price");
const totalPriceInput = document.getElementById("total_price");

// Assuming you'll fetch venue price based on selected venue
function updateTotalPrice() {
  const durationHours = durationSelect.value.split(":")[0];
  const venuePrice = parseFloat(venuePriceInput.value);

  const totalPrice = durationHours * venuePrice;
  totalPriceInput.value = totalPrice.toFixed(2); // Display two decimal places
}

durationSelect.addEventListener("change", updateTotalPrice);
venuePriceInput.addEventListener("change", updateTotalPrice);

// Call it once initially to set the total price based on initial venue price
updateTotalPrice();
