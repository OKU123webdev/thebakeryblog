@if (session()->has('success'))
    <div x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 4000)"
        x-show="show"
        class="alert position-fixed bottom-0 end-0 py-4" style="background-color: black; color: white;">
        <p>{{ session('success') }}</p>
    </div>
@endif