import Swal from "sweetalert2";
import colors from "tailwindcss/colors";

// Function to show success alert
window.showSuccessAlert = function(message) {
    Swal.fire({
        title: "Berhasil!",
        text: message,
        icon: "success",
        confirmButtonColor: colors.emerald[500],
        confirmButtonText: "OK"
    });
};

// Function to show error alert
window.showErrorAlert = function(message) {
    Swal.fire({
        title: "Gagal!",
        text: message,
        icon: "error",
        confirmButtonColor: colors.red[500],
        confirmButtonText: "OK"
    });
};

// Function to show validation errors
window.showValidationAlert = function(errors) {
    Swal.fire({
        title: "Validation Error",
        html: errors,
        icon: "error",
        confirmButtonColor: colors.red[500],
        confirmButtonText: "OK"
    });
};

// Function to show delete confirmation
window.confirmDelete = function(formId) {
    Swal.fire({
        title: "Apakah Anda yakin?",
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: colors.red[500],
        cancelButtonColor: colors.gray[400],
        confirmButtonText: "Ya, Hapus!",
        cancelButtonText: "Batal"
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit the form
            document.getElementById(formId).submit();
        }
    });
};
