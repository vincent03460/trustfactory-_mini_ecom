import './bootstrap';
import Swal from 'sweetalert2';

window.Swal = Swal;

document.addEventListener('livewire:init', () => {
    Livewire.on('show-stock-warning', (data) => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Insufficient Stock',
                html: 'The quantity you entered exceeds available stock. <strong>' + data.stockQuantity + '</strong> is the maximum available for <strong>' + data.productName + '</strong>. Quantity has been adjusted to match available stock.',
                icon: 'warning',
                confirmButtonColor: '#3b82f6',
                confirmButtonText: 'OK'
            });
        }
    });
});

window.addEventListener('show-stock-warning', (event) => {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Insufficient Stock',
            html: 'The quantity you entered exceeds available stock. <strong>' + event.detail.stockQuantity + '</strong> is the maximum available for <strong>' + event.detail.productName + '</strong>. Quantity has been adjusted to match available stock.',
            icon: 'warning',
            confirmButtonColor: '#3b82f6',
            confirmButtonText: 'OK'
        });
    }
});
