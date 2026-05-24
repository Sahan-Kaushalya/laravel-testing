<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
    <h3 class="text-lg font-bold mb-4">Welcome, {{ Auth::user()->name }}!</h3>
    
    @role('Admin')
        <div class="bg-red-100 p-4 rounded-lg mb-4 border-l-4 border-red-500">
            <h4 class="font-semibold text-red-700">Admin Control Panel</h4>
            <p class="text-sm text-red-600 mb-2">ඔබට සියලුම තොරතුරු ඇතුළත් කිරීමට, වෙනස් කිරීමට සහ මැකීමට අවසර ඇත.</p>
            <ul class="list-disc list-inside text-sm text-red-600">
                <li>Products වල විස්තර ඇතුළත් කිරීම (Create)</li>
                <li>Products වල විස්තර වෙනස් කිරීම (Edit)</li>
                <li>Products මැකීම (Delete)</li>
        </div>
    @endrole

    @role('Admin|Manager')
        <div class="bg-blue-100 p-4 rounded-lg mb-4 border-l-4 border-blue-500">
            <h4 class="font-semibold text-blue-700">Management Section</h4>
            <p class="text-sm text-blue-600">ඔබට Products වල විස්තර වෙනස් කිරීමට (Edit) අවසර ඇත.</p>
        </div>
    @endrole

    <div class="bg-white p-4 rounded-lg shadow mt-4">
        <h4 class="font-semibold text-gray-700 mb-2">Product List (All Employees)</h4>
        <p class="text-sm text-gray-500">මෙහි සියලුම සේවකයින්ට Products බලාගත හැක.</p>
        
        </div>
</div>
            </div>
        </div>
    </div>
</x-app-layout>
