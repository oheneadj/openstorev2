<section class="w-full animate-in fade-in slide-in-from-bottom-4 duration-700 delay-150">
    <x-settings.layout :heading="__('Appearance Settings')" :subheading="__('Personalize how the application looks for you.')">
        <div class="bg-base-100 rounded-3xl shadow-sm border border-base-200 overflow-hidden">
            <div class="p-6 sm:p-8">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    {{-- Light Mode --}}
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="appearance" class="peer sr-only" value="light"
                            x-model="$flux.appearance" />
                        <div
                            class="p-4 rounded-2xl border-2 border-base-200 bg-base-50 transition-all group-hover:bg-base-100 peer-checked:border-brand-500 peer-checked:bg-brand-50/10 peer-checked:ring-4 peer-checked:ring-brand-500/5">
                            <div
                                class="aspect-video w-full rounded-lg bg-white border border-base-200 mb-4 overflow-hidden flex flex-col gap-1.5 p-2 shadow-inner">
                                <div class="h-2 w-2/3 bg-base-200 rounded"></div>
                                <div class="h-2 w-full bg-base-200 rounded"></div>
                                <div class="mt-auto flex justify-between">
                                    <div class="h-3 w-8 bg-brand-500/20 rounded"></div>
                                    <div class="h-3 w-3 bg-base-200 rounded-full"></div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <span
                                    class="font-bold text-base-content/70 group-hover:text-base-content transition-colors">{{ __('Light') }}</span>
                                <div
                                    class="size-5 rounded-full border-2 border-base-300 peer-checked:border-brand-500 flex items-center justify-center p-1 transition-all">
                                    <div
                                        class="size-full rounded-full bg-brand-500 scale-0 peer-checked:scale-100 transition-transform">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </label>

                    {{-- Dark Mode --}}
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="appearance" class="peer sr-only" value="dark"
                            x-model="$flux.appearance" />
                        <div
                            class="p-4 rounded-2xl border-2 border-base-200 bg-neutral-900 transition-all group-hover:bg-neutral-800 peer-checked:border-brand-500 peer-checked:bg-brand-500/5 peer-checked:ring-4 peer-checked:ring-brand-500/5">
                            <div
                                class="aspect-video w-full rounded-lg bg-neutral-800 border border-neutral-700 mb-4 overflow-hidden flex flex-col gap-1.5 p-2 shadow-inner">
                                <div class="h-2 w-2/3 bg-neutral-700 rounded"></div>
                                <div class="h-2 w-full bg-neutral-700 rounded"></div>
                                <div class="mt-auto flex justify-between">
                                    <div class="h-3 w-8 bg-brand-500/40 rounded"></div>
                                    <div class="h-3 w-3 bg-neutral-700 rounded-full"></div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <span
                                    class="font-bold text-white/70 group-hover:text-white transition-colors">{{ __('Dark') }}</span>
                                <div
                                    class="size-5 rounded-full border-2 border-neutral-700 peer-checked:border-brand-500 flex items-center justify-center p-1 transition-all">
                                    <div
                                        class="size-full rounded-full bg-brand-500 scale-0 peer-checked:scale-100 transition-transform">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </label>

                    {{-- System Mode --}}
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="appearance" class="peer sr-only" value="system"
                            x-model="$flux.appearance" />
                        <div
                            class="p-4 rounded-2xl border-2 border-base-200 bg-base-100 transition-all group-hover:bg-base-200 peer-checked:border-brand-500 peer-checked:bg-brand-50/10 peer-checked:ring-4 peer-checked:ring-brand-500/5">
                            <div
                                class="aspect-video w-full rounded-lg bg-gradient-to-br from-white to-neutral-800 border border-base-200 mb-4 overflow-hidden flex flex-col gap-1.5 p-2 shadow-inner">
                                <div class="h-2 w-2/3 bg-base-400 rounded"></div>
                                <div class="h-2 w-full bg-base-400 rounded"></div>
                                <div class="mt-auto flex justify-between">
                                    <div class="h-3 w-8 bg-brand-500/30 rounded"></div>
                                    <div class="h-3 w-3 bg-base-400 rounded-full"></div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <span
                                    class="font-bold text-base-content/70 group-hover:text-base-content transition-colors">{{ __('System') }}</span>
                                <div
                                    class="size-5 rounded-full border-2 border-base-300 peer-checked:border-brand-500 flex items-center justify-center p-1 transition-all">
                                    <div
                                        class="size-full rounded-full bg-brand-500 scale-0 peer-checked:scale-100 transition-transform">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>

                <div class="mt-8 pt-6 border-t border-base-200 flex items-center gap-3 text-base-content/50">
                    <span class="icon-[tabler--info-circle] size-5"></span>
                    <p class="text-xs font-medium">
                        {{ __('System setting will automatically switch between light and dark themes based on your device preferences.') }}
                    </p>
                </div>
            </div>
        </div>
    </x-settings.layout>
</section>