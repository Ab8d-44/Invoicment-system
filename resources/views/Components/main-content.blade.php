<div {{ $attributes->merge(["class" => "p-16"]) }}>
    <nav class="block w-full max-w-full bg-transparent text-white shadow-none rounded-xl transition-all px-0 py-1">
    </nav>
    <div class="mt-12">
         {{ $slot }}
    </div>
</div>