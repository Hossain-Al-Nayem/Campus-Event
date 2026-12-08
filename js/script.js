// Confirm before cancelling a registration
document.querySelectorAll('.cancelForm').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm('Are you sure? This action cannot be undone.')) {
            e.preventDefault();
        }
    });
});

// Simple client-side validation for the registration form
var regForm = document.getElementById('regForm');
if (regForm) {
    regForm.addEventListener('submit', function (e) {
        var name = document.getElementById('student_name').value.trim();
        var sid = document.getElementById('student_id').value.trim();
        if (name === '' || sid === '') {
            alert('Please fill in all fields.');
            e.preventDefault();
        }
    });
}
