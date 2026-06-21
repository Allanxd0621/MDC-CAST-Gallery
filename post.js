const postBtn = document.getElementById('postBtn');
const postPanel = document.querySelector('.postPanel');

const imageInput = document.getElementById('imageInput');
const preview = document.getElementById('preview');

const step1 = document.querySelector('.step1');
const step2 = document.querySelector('.step2');

// OPEN PANEL

postBtn.addEventListener('click', function () {

    

    postPanel.classList.add('postingPanelVisible');

    // reset steps when opening
    step1.classList.remove('hidden');
    step2.classList.remove('active');

    imageInput.value = "";
    preview.src = "";
});

// IMAGE SELECT → GO TO STEP 2
imageInput.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    const reader = new FileReader();

    reader.onload = function (e) {
        preview.src = e.target.result;
    };

    reader.readAsDataURL(file);

    // switch steps
    step1.classList.add('hidden');
    step2.classList.add('active');
});
