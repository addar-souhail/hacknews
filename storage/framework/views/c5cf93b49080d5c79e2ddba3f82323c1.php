<?php
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
?>

<div class="min-h-screen bg-[#0B0F14] flex items-center justify-center px-4">

    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-600/10 border border-blue-500/20 mb-4">
                <span class="text-3xl">⚡</span>
            </div>

            <h1 class="text-3xl font-bold text-white">
                Hack<span class="text-blue-500">News</span>
            </h1>

            <p class="text-gray-400 mt-2">
                Admin Dashboard Login
            </p>
        </div>

        <div class="bg-[#111827] border border-gray-800 rounded-2xl p-8 shadow-xl">

            <h2 class="text-xl font-semibold text-white mb-2">
                Welcome back
            </h2>

            <p class="text-sm text-gray-400 mb-6">
                Sign in to manage your platform.
            </p>

            <form wire:submit="login" class="space-y-5">

                <div>
                    <label class="block text-sm text-gray-300 mb-2">
                        Email address
                    </label>

                    <input
                        type="email"
                        wire:model="email"
                        placeholder="admin@hacknews.com"
                        class="w-full bg-[#0B0F14] border border-gray-700 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500"
                    >

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-400 text-sm mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm text-gray-300 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        wire:model="password"
                        placeholder="Enter your password"
                        class="w-full bg-[#0B0F14] border border-gray-700 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500"
                    >

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-400 text-sm mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-400">
                    <input
                        type="checkbox"
                        wire:model="remember"
                        class="accent-blue-500"
                    >
                    Remember me
                </label>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white font-semibold py-3 rounded-xl transition"
                >
                    <span wire:loading.remove>Sign In</span>
                    <span wire:loading>Signing in...</span>
                </button>

            </form>

        </div>

        <p class="text-center text-gray-600 text-xs mt-6">
            © 2026 HackNews. Admin access only.
        </p>

    </div>

</div><?php /**PATH C:\Users\souha\Documents\projects\hack-news\storage\framework\views/livewire/views/6b6f5533.blade.php ENDPATH**/ ?>