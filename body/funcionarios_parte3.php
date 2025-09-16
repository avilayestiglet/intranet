<?php
<script>
function toggleClave() {
    var input = document.getElementById('claveInput');
    var icon = document.getElementById('ojoClave');
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    } else {
        input.type = "password";
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    }
}
</script>