<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('لوحة تحكم AgriSmart') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 text-center text-white">
                <div style="background-color: #ef4444;" class="p-6 rounded-xl shadow-lg">
                    <p class="text-sm uppercase tracking-wide">إجمالي التكاليف</p>
                    <h2 class="text-3xl font-bold mt-2">{{ number_format($totalCosts, 2) }} درهم</h2>
                </div>
                <div style="background-color: #3b82f6;" class="p-6 rounded-xl shadow-lg">
                    <p class="text-sm uppercase tracking-wide">إجمالي المداخيل</p>
                    <h2 class="text-3xl font-bold mt-2">{{ number_format($totalIncome, 2) }} درهم</h2>
                </div>
                <div style="background-color: #16a34a;" class="p-6 rounded-xl shadow-lg">
                    <p class="text-sm uppercase tracking-wide">صافي الربح</p>
                    <h2 class="text-3xl font-bold mt-2">{{ number_format($netProfit, 2) }} درهم</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="font-bold text-lg mb-4 text-red-600">📥 تسجيل مصروف (أسمدة، سقي...)</h3>
                    <form action="{{ route('events.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">

<select id="selection" name="type" class="w-full border-gray-300 rounded-md" required>
    <option value="أسمدة">أسمدة</option>
    <option value="سقي">سقي</option>
    <option value="حرث">حرث</option>
    <option value="يد عاملة">يد عاملة</option>
    <option value="ضريبة">ضريبة</option>
    <option value="other">شيء آخر</option>
</select>

<div id="extraField"></div>

<script>
const selection = document.getElementById("selection");
const extraField = document.getElementById("extraField");

selection.addEventListener("change", function(){

    if(this.value === "other"){
        extraField.innerHTML = `
            <input
                type="text"
                name="custom_type"
                placeholder="أدخل النوع"
                class="w-full border-gray-300 rounded-md"
            >
        `;
    }else{
        extraField.innerHTML = "";
    }

});
</script>
                            <input type="number" step="0.01" name="cost" placeholder="المبلغ بالدرهم" class="w-full border-gray-300 rounded-md" required>
                            <input type="date" name="event_date" class="w-full border-gray-300 rounded-md" required>
                            <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-md hover:bg-red-600 transition">حفظ التكلفة</button>
                        </div>
                    </form>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="font-bold text-lg mb-4 text-green-600">📤 تسجيل عملية بيع (أرباح)</h3>
                    <form action="{{ route('sales.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <input type="text" name="product" placeholder="اسم المنتج (مثلاً: طماطم)" class="w-full border-gray-300 rounded-md" required>
                            <input type="number" step="0.01" name="amount" placeholder="ثمن البيع الكلي" class="w-full border-gray-300 rounded-md" required>
                            <input type="date" name="sale_date" class="w-full border-gray-300 rounded-md" required>
                            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-md hover:bg-green-700 transition">حفظ المبيعات</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-10 bg-white p-6 rounded-lg shadow">
                <h3 class="font-bold mb-4">آخر العمليات المسجلة</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 border">التاريخ</th>
                                <th class="p-3 border">النوع / المنتج</th>
                                <th class="p-3 border">المبلغ</th>
                                <th class="p-3 border">الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $event)
                            <tr>
                                <td class="p-3 border">{{ $event->event_date }}</td>
                                <td class="p-3 border">{{ $event->type }}</td>
                                <td class="p-3 border text-red-600">-{{ $event->cost }} درهم</td>
                                <td class="p-3 border font-bold text-red-500 text-sm">مصروف</td>
                            </tr>
                            @endforeach
                            @foreach($sales as $sale)
                            <tr>
                                <td class="p-3 border">{{ $sale->sale_date }}</td>
                                <td class="p-3 border">{{ $sale->product }}</td>
                                <td class="p-3 border text-green-600">+{{ $sale->amount }} درهم</td>
                                <td class="p-3 border font-bold text-green-500 text-sm">دخل</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
