<!DOCTYPE html>
<html lang="en">
<x-head />
<x-slot name="title">Server Error</x-slot>


<body>
    <x-navbar />

    {{ $slot }}

    <x-footer />

    {{-- CKEditor Setup --}}
    <script>
        ClassicEditor
            .create(document.querySelector('#description'), {
                ckfinder: {
                    uploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}",
                }
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>

</html>
