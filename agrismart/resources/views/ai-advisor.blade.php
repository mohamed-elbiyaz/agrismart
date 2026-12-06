<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">🤖 المستشار الفلاحي الذكي</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div id="chat-box" class="h-96 overflow-y-auto mb-4 p-4 border rounded-lg bg-gray-50">
                    <div class="text-left mb-4">
                        <span class="bg-green-100 p-2 rounded-lg text-sm font-bold">AgriSmart:</span>
                        <p class="mt-1 p-2 bg-white border rounded">مرحباً بك! أنا المستشار الذكي الخاص بك. لقد قمت بتحليل أرقامك ومصاريفك. كيف يمكنني مساعدتك اليوم؟</p>
                    </div>
                </div>

                <div class="flex gap-2">
                    <input type="text" id="user-question" class="flex-1 border-gray-300 rounded-lg" placeholder="اسأل عن الري، التسميد، أو الأرباح...">
                    <button style="background-color: #10B981;" onclick="askAI()" class="bg-green-600 text-white px-6 py-2 rounded-lg">إرسال</button>
                </div>

            </div>
        </div>
    </div>

    <script>
        function askAI() {
            let question = document.getElementById('user-question').value;
            let chatBox = document.getElementById('chat-box');

            if(!question) return;

            // إضافة سؤال المستخدم للشاشة
            chatBox.innerHTML += `<div class="text-right mb-4">
                <span class="bg-blue-100 p-2 rounded-lg text-sm font-bold">أنت:</span>
                <p class="mt-1 p-2 bg-blue-50 border rounded">${question}</p>
            </div>`;

            document.getElementById('user-question').value = '';

            // إرسال الطلب للسيرفر
            fetch("{{ route('ai.ask') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ question: question })
            })
            .then(res => res.json())
            .then(data => {
                chatBox.innerHTML += `<div class="text-left mb-4">
                    <span class="bg-green-100 p-2 rounded-lg text-sm font-bold">AgriSmart:</span>
                    <p class="mt-1 p-2 bg-white border rounded">${data.answer}</p>
                </div>`;
                chatBox.scrollTop = chatBox.scrollHeight;
            });
        }
    </script>
</x-app-layout>