/*
Template Name: GreenCart - Multipurpose Food Tailwind CSS Template
Version: 1.0
Author: coderthemes
Email: support@coderthemes.com
*/

import Dropzone from "dropzone";
import Quill from "quill";
import flatpickr from "flatpickr";

document.addEventListener("DOMContentLoaded", () => {
    const addProductImage = new Dropzone(".product-dropzone", {});
    const addAdditionalImages = new Dropzone(".additional-dropzone", {});
});

document.addEventListener('DOMContentLoaded', function() {
    const editorEl = document.querySelector('#editor');
    const form = document.querySelector('#productForm');
    const hiddenInput = document.querySelector('#hiddenDescription');

    // Inisialisasi Quill
    const quill = new Quill('#editor', {
        theme: 'snow'
    });

    // Ambil isi awal dari atribut data
    const initialContent = editorEl.dataset.initialContent || '';
    quill.root.innerHTML = initialContent;

    // Saat submit form, isi hidden input
    form.addEventListener('submit', function() {
        hiddenInput.value = quill.root.innerHTML;
    });
});

flatpickr("#datepicker-basic", { defaultDate: new Date() });

flatpickr("#timepicker", {
    enableTime: true,
    noCalendar: true,
    dateFormat: "H:i",
    defaultDate: "13:45",
});
