// document.addEventListener('DOMContentLoaded', () => {
//     const seats = document.querySelectorAll('.seat');
//     const selectedSeatsInput = document.getElementById('selectedSeats');

//     seats.forEach(seat => {
//         seat.addEventListener('click', () => {
//             seat.classList.toggle('selected');
//             updateSelectedSeats();
//         });
//     });

//     function updateSelectedSeats() {
//         const selectedSeats = [];
//         seats.forEach(seat => {
//             if (seat.classList.contains('selected')) {
//                 selectedSeats.push(seat.getAttribute('data-seat'));
//             }
//         });
//         selectedSeatsInput.value = selectedSeats.join(',');
//     }
// });
document.addEventListener('DOMContentLoaded', () => {
    const seats = document.querySelectorAll('.seat');
    const selectedSeatsInput = document.getElementById('selectedSeats');

    seats.forEach(seat => {
        seat.addEventListener('click', () => {
            seat.classList.toggle('selected');
            updateSelectedSeats();
        });
    });

    function updateSelectedSeats() {
        const selectedSeats = [];
        seats.forEach(seat => {
            if (seat.classList.contains('selected')) {
                selectedSeats.push(seat.getAttribute('data-seat'));
            }
        });
        selectedSeatsInput.value = selectedSeats.join(',');
    }
});