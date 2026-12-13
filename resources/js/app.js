// Upload de imagem via arrastar e soltar (modal Criar Post)
(function () {
    var dropZone = document.querySelector('[data-image-drop-zone]');
    var fileInput = document.querySelector('[data-image-file-input]');
    var preview = document.querySelector('[data-image-preview]');
    var previewImg = document.querySelector('[data-image-preview-img]');
    var removeBtn = document.querySelector('[data-image-remove]');
    var dropText = document.querySelector('[data-image-drop-text]');

    if (!dropZone || !fileInput) return;

    function handleFiles(files) {
        if (files.length === 0) return;
        var file = files[0];
        if (!file.type.startsWith('image/')) return;
        fileInput.files = files;
        var url = URL.createObjectURL(file);
        previewImg.src = url;
        dropZone.hidden = true;
        preview.hidden = false;
        dropText.textContent = 'Arquivo selecionado: ' + file.name;
    }

    dropZone.addEventListener('click', function () {
        fileInput.click();
    });

    fileInput.addEventListener('change', function () {
        handleFiles(fileInput.files);
    });

    ['dragenter', 'dragover'].forEach(function (evt) {
        dropZone.addEventListener(evt, function (e) {
            e.preventDefault();
            dropZone.classList.add('border-[#1D4ED8]', 'bg-[#EFF6FF]');
        });
    });

    ['dragleave', 'drop'].forEach(function (evt) {
        dropZone.addEventListener(evt, function (e) {
            e.preventDefault();
            dropZone.classList.remove('border-[#1D4ED8]', 'bg-[#EFF6FF]');
        });
    });

    dropZone.addEventListener('drop', function (e) {
        handleFiles(e.dataTransfer.files);
    });

    if (removeBtn) {
        removeBtn.addEventListener('click', function () {
            fileInput.value = '';
            preview.hidden = true;
            dropZone.hidden = false;
            dropText.textContent = 'Drag and drop here or Browse files';
        });
    }
})();
