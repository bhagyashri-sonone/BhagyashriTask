<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @php
                    $name = Auth::user()->name;
                    @endphp
                    {!! 'Hello <strong>' . $name . '</strong>, you are logged in, ' !!}
                    <table class="table center">
                        <tr>
                            <td>Name</td>
                            <td>{{Auth::user()->name}}</td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>{{Auth::user()->email}}</td>
                        </tr>
                        <tr>
                            <td>Mobile</td>
                            <td>{{Auth::user()->mobile}}</td>
                        </tr>
                        <tr>
                            <td>Country</td>
                            <td>{{App\Models\User::getCountryName(Auth::user()->countryId) }}</td>
                        </tr>
                        <tr>
                            <td>State</td>
                            <td>{{App\Models\User::getStateName(Auth::user()->stateId) }}</td>

                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<style>
    table,
    td,
    th {
        border: 1px solid #ddd;
        text-align: left;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        padding: 10px;
    }
</style>