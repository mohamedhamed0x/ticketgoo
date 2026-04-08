@once
    @push('header')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" />
    @endpush
@endonce


<div class="col-12 {{hidden_on_show()}}">
    <div class="card">
        <div class="card-header">
            <label for="files" class="card-title">{{__('Unit files')}}</label>
        </div>
        <div class="card-body">

            <div class="dropzone dropzone-area" id="myDropzone2">
                <div class="dz-message">{{__('Drop files here or click to upload.')}}</div>
            </div>
        </div>
    </div>
</div>
<div id="uploaded_files_containerr"></div>
@once
    @push('footer')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    @endpush
@endonce
@push('footer')
    <script>
        Dropzone.autoDiscover = false;

        if (Dropzone.instances.length) {
            Dropzone.instances.forEach(dz => dz.destroy());
        }

        var imageDropzone = new Dropzone("#myDropzone", {
            url: "{{ route('upload') }}",
            paramName: "file",
            maxFilesize: 2,
            acceptedFiles: 'image/*',
            addRemoveLinks: true,
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 10,
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            init: function() {
                var myDropzone = this;

                myDropzone.on("successmultiple", function(files, response) {
                    var filenames = response.images;
                    var container = document.getElementById("uploaded_files_container");
                    container.innerHTML = '';
                    filenames.forEach(function(filename) {
                        var input = document.createElement("input");
                        input.type = "hidden";
                        input.name = "uploaded_images[]";
                        input.value = filename;
                        container.appendChild(input);
                    });
                });

                myDropzone.on("errormultiple", function(files, response) {
                    console.error("Error uploading files", response);
                });
            }
        });

        var filesDropzone = new Dropzone("#myDropzone2", {
            url: "{{ route('upload') }}",
            paramName: "file",
            maxFilesize: 10,
            acceptedFiles: 'image/*,application/pdf',
            addRemoveLinks: true,
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 10,
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            init: function() {
                var myDropzone2 = this;

                myDropzone2.on("successmultiple", function(files, response) {
                    var filenames2 = response.images;
                    var container2 = document.getElementById("uploaded_files_containerr");
                    container2.innerHTML = '';
                    filenames2.forEach(function(filename) {
                        var input = document.createElement("input");
                        input.type = "hidden";
                        input.name = "uploaded_files[]";
                        input.value = filename;
                        container2.appendChild(input);
                    });
                });

                myDropzone2.on("errormultiple", function(files, response) {
                    console.error("Error uploading files", response);
                });
            }
        });

        var form = document.getElementById("form");

        form.addEventListener("submit", function(e) {
            e.preventDefault();
            e.stopPropagation();

            var totalDropzones = [imageDropzone, filesDropzone];
            var completedDropzones = 0;

            function checkIfAllComplete() {
                setTimeout(function() {
                    if (totalDropzones.some(dz => dz.getUploadingFiles().length > 0)) {
                        console.log("There are ongoing uploads in Dropzone.");
                    } else {
                        console.log("No ongoing uploads in Dropzone.");
                        form.submit();
                    }
                }, 3000);
            }

            totalDropzones.forEach(function(dropzoneFinal) {
                if (dropzoneFinal.getQueuedFiles().length > 0 || dropzoneFinal.getUploadingFiles().length > 0) {
                    dropzoneFinal.on("complete", function() {
                        completedDropzones++;
                        checkIfAllComplete();
                    });

                    dropzoneFinal.on("error", function() {
                        completedDropzones++;
                        checkIfAllComplete();
                    });

                    dropzoneFinal.processQueue();
                } else {
                    completedDropzones++;
                    checkIfAllComplete();
                }
            });
        });
    </script>

@endpush
