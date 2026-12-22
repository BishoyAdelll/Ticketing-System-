<div>
    @if($isSubmitted)
        <!-- شاشة النجاح -->
        <div class="bg-[#093824] text-white rounded-2xl p-8 md:p-12 text-center shadow-lg my-6">
            <div
                class="w-20 h-20 bg-[#e5a93b] rounded-full flex items-center justify-center mx-auto mb-6 shadow-md shrink-0">
                <svg class="w-10 h-10 text-gray-900" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>

            <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-3 tracking-tight">
                Thank you,<br class="hidden sm:inline"> we'll be in touch.
            </h2>

            <p class="text-emerald-100 text-lg mb-8 max-w-md mx-auto">
                Our sales team will contact you shortly.
            </p>

            <button onclick="window.location.reload();"
                class="inline-flex items-center gap-2 bg-[#e5a93b] hover:bg-[#d4982a] text-gray-900 font-bold px-6 py-3 rounded-xl shadow transition duration-200 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                    </path>
                </svg>
                <span>Submit Another Inquiry</span>
            </button>
        </div>
    @else
        <form wire:submit.prevent="saveLead">

            <!-- Section 1: Property Details (الاهتمام ونوع العقار والمساحة) -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 max-w-7xl mx-auto font-sans mb-5">
                <div class="flex items-center gap-3 mb-6">
                    <span
                        class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">1</span>
                    <h2 class="text-xl font-bold text-gray-900">Property Details</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Category (سكني / تجاري إداري) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Category <span
                                class="text-red-500">*</span></label>
                        <select wire:model.live="category"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#093824] focus:ring-2 focus:ring-[#093824]/20 text-sm outline-none transition bg-white">
                            <option value="residential">سكني</option>
                            <option value="commercial_administrative">تجاري إداري</option>
                        </select>
                        @error('category') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Property Type (شقة، فيلا / تجاري، إداري) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Property Type <span
                                class="text-red-500">*</span></label>
                        <select wire:model="property_type"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#093824] focus:ring-2 focus:ring-[#093824]/20 text-sm outline-none transition bg-white">
                            <option value="">اختر نوع الوحدة...</option>
                            @if($category === 'residential')
                                <option value="apartment">شقة</option>
                                <option value="villa">فيلا</option>
                            @else
                                <option value="commercial">تجاري</option>
                                <option value="administrative">إداري</option>
                            @endif
                        </select>
                        @error('property_type') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- District (تجمع / عاصمة) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">District / Location <span
                                class="text-red-500">*</span></label>
                        <select wire:model="district"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#093824] focus:ring-2 focus:ring-[#093824]/20 text-sm outline-none transition bg-white">
                            <option value="">اختر المنطقة...</option>
                            <option value="New Cairo">التجمع</option>
                            <option value="New Capital">العاصمة الإدارية</option>
                            <option value="Other">أخرى</option>
                        </select>
                        @error('district') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Area (المساحة بالمتر) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Area (m²) <span
                                class="text-red-500">*</span></label>
                        <input type="number" wire:model="area" placeholder="e.g. 150"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#093824] focus:ring-2 focus:ring-[#093824]/20 text-sm outline-none transition">
                        @error('area') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2: Financial Details (الميزانية والمقدم والتقسيط) -->
            <div class="bg-white my-5 p-8 rounded-2xl shadow-sm border border-gray-100 max-w-7xl mx-auto font-sans">
                <div class="flex items-center gap-3 mb-6">
                    <span
                        class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">2</span>
                    <h2 class="text-xl font-bold text-gray-900">Financial Details</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <!-- Budget -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Budget <span
                                class="text-red-500">*</span></label>
                        <input type="number" step="0.01" wire:model="budget" placeholder="e.g. 5000000"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#093824] focus:ring-2 focus:ring-[#093824]/20 text-sm outline-none transition">
                        @error('budget') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Down Payment (الدفعة المقدمة) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Down Payment <span
                                class="text-red-500">*</span></label>
                        <input type="number" step="0.01" wire:model="down_payment" placeholder="e.g. 500000"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#093824] focus:ring-2 focus:ring-[#093824]/20 text-sm outline-none transition">
                        @error('down_payment') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Installment Years (عدد سنوات التقسيط) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Installment Years <span
                                class="text-red-500">*</span></label>
                        <input type="number" wire:model="installment_years" placeholder="e.g. 7"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#093824] focus:ring-2 focus:ring-[#093824]/20 text-sm outline-none transition">
                        @error('installment_years') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 3: Contact Information -->
            <div class="bg-white my-5 p-8 rounded-2xl shadow-sm border border-gray-100 max-w-7xl mx-auto font-sans">
                <div class="flex items-center gap-3 mb-6">
                    <span
                        class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">3</span>
                    <h2 class="text-xl font-bold text-gray-900">Contact Information</h2>
                </div>

                <!-- Interested Checkbox أولاً أو أسفل البيانات -->
                <div class="mb-6">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <!-- استخدام wire:model.live لتحديث العرض فورياً -->
                        <input type="checkbox" wire:model.live="interested"
                            class="w-4 h-4 rounded border-gray-300 text-[#093824] focus:ring-[#093824]">
                        <span class="text-sm text-gray-700 font-medium">مهتم بالتواصل والمتابعة</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Name (الاسم يظهر دائماً) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name <span
                                class="text-red-500">*</span></label>
                        <input type="text" wire:model="name" placeholder="الاسم الكامل"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#093824] focus:ring-2 focus:ring-[#093824]/20 text-sm outline-none transition">
                        @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Phone Number (يظهر فقط إذا تم تحديد checkbox مهتم بالتواصل) -->
                    @if($interested)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number <span
                                    class="text-red-500">*</span></label>
                            <input type="text" wire:model="phone" placeholder="رقم التليفون للتواصل"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#093824] focus:ring-2 focus:ring-[#093824]/20 text-sm outline-none transition">
                            @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    @endif
                </div>

                <!-- زر الإرسال -->
                <div class="flex justify-end pt-4 border-t border-gray-100">
                    <button type="submit"
                        class="w-full sm:w-auto bg-[#093824] text-white px-8 py-3.5 rounded-xl font-medium hover:bg-emerald-900 transition shadow-md cursor-pointer">
                        Submit Inquiry
                    </button>
                </div>
            </div>

        </form>
    @endif
</div>