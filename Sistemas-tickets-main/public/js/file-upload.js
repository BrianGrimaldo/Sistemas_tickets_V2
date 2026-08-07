/**
 * Gestión de Carga de Evidencia en Tickets
 * Ubicación: Página de creación de tickets
 * Funciones: Validación de archivos, previsualizaciones, drag-drop
 */

document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('evidencia');
    const previewsContainer = document.getElementById('evidence-previews-container');
    const fileChosen = document.getElementById('file-chosen');

    if (!fileInput || !previewsContainer || !fileChosen) {
        console.error('Error: file-upload elementos no encontrados');
        return;
    }

    let selectedFiles = [];
    const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'docx', 'doc', 'xls', 'xlsx', 'txt', 'zip'];
    const maxFileSize = 5 * 1024 * 1024; // 5MB

    /**
     * Validar y agregar archivos
     */
    function validateAndAddFiles(filesList) {
        let addedCount = 0;
        let errors = [];

        for (let i = 0; i < filesList.length; i++) {
            const file = filesList[i];
            const ext = file.name.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(ext)) {
                errors.push(`${file.name}: Tipo no permitido`);
                continue;
            }

            if (file.size > maxFileSize) {
                errors.push(`${file.name}: Archivo muy grande (máx 5MB)`);
                continue;
            }

            const isDuplicate = selectedFiles.some(f => f.name === file.name && f.size === file.size);
            if (isDuplicate) {
                errors.push(`${file.name}: Ya existe`);
                continue;
            }

            selectedFiles.push(file);
            addedCount++;
        }

        if (errors.length > 0) {
            alert('⚠️ Errores:\n' + errors.join('\n'));
        }

        updateFileInputAndPreviews();
    }

    /**
     * Actualizar input y previsualizaciones
     */
    function updateFileInputAndPreviews() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(f => dataTransfer.items.add(f));
        fileInput.files = dataTransfer.files;

        fileChosen.textContent = `${selectedFiles.length} archivo${selectedFiles.length !== 1 ? 's' : ''} cargado${selectedFiles.length !== 1 ? 's' : ''}`;

        previewsContainer.innerHTML = '';

        selectedFiles.forEach((file, idx) => {
            const ext = file.name.split('.').pop().toLowerCase();
            const isImg = ['jpg', 'jpeg', 'png', 'gif'].includes(ext);

            const card = document.createElement('div');
            card.style.cssText = 'width:140px; display:flex; flex-direction:column; gap:0.3rem; padding:0.5rem; border:1px solid #e2e6ed; border-radius:8px; background:#f9fafb;';

            if (isImg) {
                const img = document.createElement('img');
                img.style.cssText = 'width:100%; height:100px; object-fit:cover; border-radius:4px; display:block;';

                const reader = new FileReader();
                reader.onload = (e) => img.src = e.target.result;
                reader.readAsDataURL(file);

                card.appendChild(img);
            } else {
                const icon = document.createElement('div');
                icon.style.cssText = 'width:100%; height:100px; display:flex; align-items:center; justify-content:center; font-size:2.5rem; background:#f1f5f9; border-radius:4px;';
                icon.textContent = '📄';
                card.appendChild(icon);

                const label = document.createElement('div');
                label.style.cssText = 'font-size:0.7rem; font-weight:600; color:var(--text-primary); text-align:center; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; padding:0 0.25rem;';
                label.textContent = ext.toUpperCase();
                card.appendChild(label);
            }

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.style.cssText = 'background:#dc2626; color:#fff; border:none; padding:0.3rem; border-radius:4px; font-size:0.7rem; cursor:pointer; font-weight:600; width:100%;';
            removeBtn.textContent = '✕ Eliminar';
            removeBtn.onclick = (e) => {
                e.preventDefault();
                removeFile(idx);
            };
            card.appendChild(removeBtn);

            previewsContainer.appendChild(card);
        });
    }

    /**
     * Eliminar archivo
     */
    function removeFile(index) {
        selectedFiles.splice(index, 1);
        updateFileInputAndPreviews();
    }

    // Eventos de archivo
    fileInput.addEventListener('change', function() {
        validateAndAddFiles(this.files);
    });

    // Pegado desde clipboard
    document.addEventListener('paste', function(e) {
        const items = (e.clipboardData || e.originalEvent.clipboardData).items;
        for (let index in items) {
            const item = items[index];
            if (item.kind === 'file') {
                const file = item.getAsFile();
                const fileExtension = file.type.split('/')[1] || 'png';
                const pastedFile = new File([file], "portapapeles_img_" + Date.now() + "." + fileExtension, { type: file.type });
                validateAndAddFiles([pastedFile]);
            }
        }
    });
});
