document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const courseForm = document.getElementById('courseForm');
    const enrollmentForm = document.getElementById('enrollmentForm');

    const emailInput = document.getElementById('userEmail');
    const passwordInput = document.getElementById('userPassword');
    const usernameInput = document.getElementById('userName');

    const courseCodeInput = document.getElementById('courseCode');
    const courseNameInput = document.getElementById('courseName');
    const courseCreditInput = document.getElementById('courseCredit');

    const loginFormError = document.getElementById('loginFormError');
    const registerFormError = document.getElementById('registerFormError');
    const courseFormError = document.getElementById('courseFormError');
    const enrollmentFormError = document.getElementById('enrollmentFormError');

    const gradeInput = document.getElementById('grade');
    const courseIdInput = document.getElementById('courseId');

    const currentForm = loginForm || registerForm || courseForm || enrollmentForm;
    if (!currentForm) return;

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    function validateLoginForm() {
        let isValid = true;
        
        loginFormError.textContent = '';

        if (!passwordInput.value) {
            loginFormError.textContent = 'Password is required';
            isValid = false;
        }

        if(emailInput.value == "admin"){
            return true;
        }
        
        if (!emailInput.value.trim()) {
            loginFormError.textContent = 'Email is required';
            isValid = false;
        } else if (!isValidEmail(emailInput.value.trim())) {
            loginFormError.textContent = 'Please enter a valid email address';
            isValid = false;
        }

        return isValid;
    }

    function validateRegisterForm() {
        let isValid = true;
        
        registerFormError.textContent = '';
        
        if (!passwordInput.value) {
            registerFormError.textContent = 'Password is required';
            registerFormError.classList.remove("form-success");
            registerFormError.classList.add("form-error");
            isValid = false;
        } else if (passwordInput.value.length < 6) {
            registerFormError.textContent = 'Password must be at least 6 characters';
            registerFormError.classList.remove("form-success");
            registerFormError.classList.add("form-error");
            isValid = false;
        }

        if (!emailInput.value.trim()) {
            registerFormError.textContent = 'Email is required';
            registerFormError.classList.remove("form-success");
            registerFormError.classList.add("form-error");
            isValid = false;
        } else if (!isValidEmail(emailInput.value.trim())) {
            registerFormError.textContent = 'Please enter a valid email address';
            registerFormError.classList.remove("form-success");
            registerFormError.classList.add("form-error");
            isValid = false;
        }

        if (!usernameInput.value) {
            registerFormError.textContent = 'Username is required';
            registerFormError.classList.remove("form-success");
            registerFormError.classList.add("form-error");
            isValid = false;
        } else if (usernameInput.value.trim().length < 6 || usernameInput.value.trim().length > 12) {
            registerFormError.textContent = 'Username must be at least 6 - 12 characters';
            registerFormError.classList.remove("form-success");
            registerFormError.classList.add("form-error");
            isValid = false;
        }

        return isValid;
    }

    function validateCourseForm() {
        let isValid = true;
        
        courseFormError.textContent = '';
        courseFormError.style.display = "hidden";
        
        if (!courseCreditInput.value) {
            courseFormError.textContent = 'Course credit is required';
            courseFormError.style.display = "block";
            isValid = false;
        } else if (courseCreditInput.value <= 0) {
            courseFormError.textContent = 'Course credit must be at least 1 credit';
            courseFormError.style.display = "block";
            isValid = false;
        }

        if (!courseNameInput.value.trim()) {
            courseFormError.textContent = 'Course name is required';
            courseFormError.style.display = "block";
            isValid = false;
        } else if (courseNameInput.value.trim() < 5) {
            courseFormError.textContent = 'Course name must be at least 5 characters';
            courseFormError.style.display = "block";
            isValid = false;
        }

        if (!courseCodeInput.value) {
            courseFormError.textContent = 'Course code is required';
            courseFormError.style.display = "block";
            isValid = false;
        } else if (courseCodeInput.value.length != 11) {
            courseFormError.textContent = 'Course code must has 11 characters';
            courseFormError.style.display = "block";
            isValid = false;
        }

        return isValid;
    }

    function validateEnrollmentForm() {
        let isValid = true;
        
        enrollmentFormError.textContent = '';
        enrollmentFormError.style.display = "hidden";

        if (gradeInput.value == 'option') {
            enrollmentFormError.textContent = 'Please select the grade';
            enrollmentFormError.style.display = "block";
            isValid = false;
        } 

        if (courseIdInput.value == 'option') {
            enrollmentFormError.textContent = 'Please select the course';
            enrollmentFormError.style.display = "block";
            isValid = false;
        } 

        return isValid;
    }

    currentForm.addEventListener('submit', function(event) {
        let isValid = false;
        
        if (currentForm.id === 'loginForm') {
            isValid = validateLoginForm();
        } else if (currentForm.id === 'registerForm') {
            isValid = validateRegisterForm();
        } else if(currentForm.id === 'courseForm'){
            isValid = validateCourseForm();
        } else if(currentForm.id === 'enrollmentForm'){
            isValid = validateEnrollmentForm();
        }
        
        if (!isValid) {
            event.preventDefault();
        }
    });
});