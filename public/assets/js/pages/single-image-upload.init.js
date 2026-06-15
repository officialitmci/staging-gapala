/**
 * Single Image Upload with FilePond
 * For single image upload only (maxFiles: 1)
 * Based on FilePond template from forms-file-uploads.html
 */

// Register FilePond plugins
FilePond.registerPlugin(
    FilePondPluginFileEncode,
    FilePondPluginFileValidateSize,
    FilePondPluginImageExifOrientation,
    FilePondPluginImagePreview
);

// Initialize single image upload
document.addEventListener('DOMContentLoaded', function() {
    // Find all elements with class 'filepond-single-image'
    const singleImageElements = document.querySelectorAll('.filepond-single-image');

    singleImageElements.forEach(function(element) {
        FilePond.create(element, {
            // Single image only
            maxFiles: 1,
            
            // Accept only images
            acceptedFileTypes: ['image/*'],
            
            // Maximum file size: 5MB
            maxFileSize: '5MB',
            
            // Image preview settings
            imagePreviewHeight: 200,
            imagePreviewWidth: '100%',
            imagePreviewAspectRatio: 'auto',
            imageResizeTargetWidth: 800,
            imageResizeTargetHeight: 800,
            imageResizeMode: 'contain',
            
            // Label settings
            labelIdle: 'Drag & Drop gambar atau <span class="filepond--label-action">Browse</span>',
            labelInvalidField: 'Field berisi file yang tidak valid',
            labelFileWaitingForSize: 'Menunggu ukuran',
            labelFileSizeNotAvailable: 'Ukuran tidak tersedia',
            labelFileLoading: 'Memuat',
            labelFileLoadError: 'Error saat memuat',
            labelFileProcessing: 'Mengupload',
            labelFileProcessingComplete: 'Upload selesai',
            labelFileProcessingAborted: 'Upload dibatalkan',
            labelFileProcessingError: 'Error saat upload',
            labelFileProcessingRevertError: 'Error saat membatalkan',
            labelFileRemoveError: 'Error saat menghapus',
            labelTapToCancel: 'tap untuk membatalkan',
            labelTapToRetry: 'tap untuk mencoba lagi',
            labelTapToUndo: 'tap untuk undo',
            labelButtonRemoveItem: 'Hapus',
            labelButtonAbortItemLoad: 'Batalkan',
            labelButtonRetryItemLoad: 'Coba lagi',
            labelButtonAbortItemProcessing: 'Batalkan',
            labelButtonUndoItemProcessing: 'Undo',
            labelButtonRetryItemProcessing: 'Coba lagi',
            labelButtonProcessItem: 'Upload',
            
            // Style settings
            stylePanelLayout: 'modern',
            stylePanelAspectRatio: 'auto',
            styleItemPanelAspectRatio: 'auto',
            styleButtonRemoveItemPosition: 'left',
            styleButtonProcessItemPosition: 'right',
            styleLoadIndicatorPosition: 'right',
            styleProgressIndicatorPosition: 'right',
            
            // Other settings
            allowMultiple: false,
            allowReorder: false,
            allowReplace: true,
            instantUpload: false,
            credits: false
        });
    });
});
