@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl'
])

@php
$maxWidthMap = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
];
$maxWidth = $maxWidthMap[$maxWidth ?? '2xl'] ?? 'sm:max-w-2xl';
@endphp

<dialog
    x-data="{
        show: @js($show),
        openModal() {
            if (this.$refs.dialog && !this.$refs.dialog.open) {
                this.$refs.dialog.showModal();
            }
            this.show = true;
        },
        closeModal() {
            if (this.$refs.dialog && this.$refs.dialog.open) {
                this.$refs.dialog.close();
            }
            this.show = false;
        },
        handleBackdropClick(e) {
            if (e.target !== this.$refs.dialog) return;
            const rect = this.$refs.dialog.getBoundingClientRect();
            const isInDialog = (
                rect.top <= e.clientY &&
                e.clientY <= rect.top + rect.height &&
                rect.left <= e.clientX &&
                e.clientX <= rect.left + rect.width
            );
            if (!isInDialog) {
                this.closeModal();
            }
        }
    }"
    x-ref="dialog"
    x-init="
        if (show) openModal();
        $watch('show', value => value ? openModal() : closeModal());
    "
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') openModal()"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') closeModal()"
    x-on:close="show = false; $dispatch('modal-closed', '{{ $name }}')"
    x-on:cancel="show = false; $dispatch('modal-closed', '{{ $name }}')"
    @click="handleBackdropClick($event)"
    closedby="any"
    class="modern-dialog fixed inset-0 z-50 w-full {{ $maxWidth }} mx-auto p-4 sm:p-0 outline-none"
>
    <div
        class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl border border-slate-200/80 dark:border-gray-700/80 w-full"
    >
        {{ $slot }}
    </div>
</dialog>
