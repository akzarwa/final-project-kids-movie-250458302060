<div
    x-data="{
        show: false,
        message: ''
    }"
    x-on:toast.window="
        message = $event.detail.message;
        show = true;
        setTimeout(() => show = false, 2500);
    "
    x-show="show"
    x-transition.opacity.scale.95
    class="fixed top-6 right-6 z-50"
    style="display: none;">
    <div class="flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg
                bg-white border-2 border-yellow-200">

        <div class="text-2xl">🐣</div>

        <div class="text-sm font-semibold text-blue-900"
            x-text="message">
        </div>
    </div>
</div>
