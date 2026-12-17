@if(session('success'))
    <div class="bg-green-100 text-green-800 border border-green-200 rounded-md p-4 mb-4">
        {{ session('success') }}
    </div>
@endif