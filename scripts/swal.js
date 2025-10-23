Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

function showSuccessToast(message) {
    Swal.fire({
        icon: 'success',
        title: message,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });
}

function showErrorToast(message) {
    Swal.fire({
        icon: 'error',
        title: message,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000
    });
}

function showConfirmDialog(title, text, confirmCallback) {
    Swal.fire({
        title: title,
        text: text,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed && confirmCallback) {
            confirmCallback();
        }
    });
}

function showLoading(title = 'Please wait...') {
    Swal.fire({
        title: title,
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
}

function hideLoading() {
    Swal.close();
}

function validateForm(formData, rules) {
    for (let field in rules) {
        const value = formData.get(field);
        const rule = rules[field];
        
        if (rule.required && (!value || value.trim() === '')) {
            showErrorToast(`${rule.label} is required`);
            return false;
        }
        
        if (rule.minLength && value && value.length < rule.minLength) {
            showErrorToast(`${rule.label} must be at least ${rule.minLength} characters long`);
            return false;
        }
        
        if (rule.match && value !== formData.get(rule.match)) {
            showErrorToast(`${rule.label} does not match`);
            return false;
        }
    }
    
    return true;
}

const validationRules = {
    username: {
        label: 'Username',
        required: true,
        minLength: 3
    },
    first_name: {
        label: 'First Name',
        required: true
    },
    last_name: {
        label: 'Last Name',
        required: true
    },
    password: {
        label: 'Password',
        required: true,
        minLength: 8
    },
    confirm_password: {
        label: 'Confirm Password',
        required: true,
        match: 'password'
    }
};