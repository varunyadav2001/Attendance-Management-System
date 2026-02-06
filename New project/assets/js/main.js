// Client-side UI behavior and validation
document.addEventListener('DOMContentLoaded', function(){
  const attendanceForm = document.getElementById('attendanceForm');
  if (attendanceForm) {
    const radios = attendanceForm.querySelectorAll('input[name="status"]');
    const reasonWrap = document.getElementById('reasonWrap');
    const reasonField = document.getElementById('reason');

    function toggleReason() {
      const val = attendanceForm.querySelector('input[name="status"]:checked').value;
      if (val === 'Absent') {
        reasonWrap.style.display = 'block';
        reasonField.setAttribute('required', 'required');
      } else {
        reasonWrap.style.display = 'none';
        reasonField.removeAttribute('required');
      }
    }

    radios.forEach(r => r.addEventListener('change', toggleReason));
    toggleReason();

    attendanceForm.addEventListener('submit', function(e){
      const status = attendanceForm.querySelector('input[name="status"]:checked').value;
      const reason = reasonField.value.trim();
      if (status === 'Absent' && reason === '') {
        e.preventDefault();
        alert('Please provide a reason for absence.');
      }
    });
  }

  // Basic login validation
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', function(e){
      const email = loginForm.querySelector('input[name="email"]').value.trim();
      const pass = loginForm.querySelector('input[name="password"]').value;
      if (!email || pass.length < 6) {
        e.preventDefault();
        alert('Please enter a valid email and password (6+ chars).');
      }
    });
  }
});