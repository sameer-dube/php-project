document.getElementById('bookingForm').addEventListener('submit', function (e) {
  e.preventDefault();
  alert('Booking submitted successfully!');
  this.reset();
});
