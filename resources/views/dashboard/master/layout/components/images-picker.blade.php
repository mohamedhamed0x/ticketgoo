@once
    @push('header')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" />
    @endpush
@endonce
<div class="col-12  {{hidden_on_show()}}">
    <div class="card">
        <div class="card-header">
            <label for="images" class="card-title">{{__('Unit images')}}</label>
        </div>
        <div class="card-body">

            <div class="dropzone dropzone-area" id="myDropzone">
                <div class="dz-message">{{__('Drop images here or click to upload.')}}</div>
            </div>
        </div>
    </div>
</div>
<div id="uploaded_files_container"></div>


@once
    @push('footer')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    @endpush
@endonce

@push('footer')
    <script>
        (function() {
            var originalOpen = XMLHttpRequest.prototype.open;
            var originalSend = XMLHttpRequest.prototype.send;
            var activeXhrRequests = 0;

            XMLHttpRequest.prototype.open = function() {
                this._xhrStarted = false;
                return originalOpen.apply(this, arguments);
            };

            XMLHttpRequest.prototype.send = function() {
                if (!this._xhrStarted) {
                    activeXhrRequests++;
                    this._xhrStarted = true;
                }

                var self = this;

                // Add event listeners for different request states
                this.addEventListener('loadend', function() {
                    if (self._xhrStarted) {
                        activeXhrRequests--;
                        self._xhrStarted = false;
                    }
                });

                this.addEventListener('abort', function() {
                    if (self._xhrStarted) {
                        activeXhrRequests--;
                        self._xhrStarted = false;
                    }
                });

                this.addEventListener('error', function() {
                    if (self._xhrStarted) {
                        activeXhrRequests--;
                        self._xhrStarted = false;
                    }
                });

                return originalSend.apply(this, arguments);
            };

            window.checkActiveXhr = function() {
                return activeXhrRequests > 0;
            };
        })();
    </script>
@endpush
