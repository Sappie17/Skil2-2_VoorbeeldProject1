<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>



<div class="md:w-4/5">

<div class="flex sm:flex-row flex-col gap-8 xl:gap-60">
    <div class="flex-col">
        <h2 class="text-2xl font-bold my-4">Openingsuren</h2>
        <table class="table-auto">
<table class="table-auto w-full divide-y divide-x border shadow rounded">
    <tbody>
    @foreach($dagen as $dag => $tijden)
        <tr>
            <td class="border px-4 py-2">{{ __($dag) }}</td>
            <td class="border px-4 py-2">
            @foreach($tijden as $tijd)
                {{ date('H:i', strtotime($tijd->time_start)) }}u - {{ date('H:i', strtotime($tijd->time_end)) }}u<br>
            @endforeach
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@if ($speciale_dagen->count())
    <div class="mt-4">
        <h3 class="text-xl font-bold my-4">Uitzonderlijk open op</h3>
        <table class="table-auto w-full divide-y divide-x border shadow rounded">
            <tbody>
            @foreach($speciale_dagen as $dag => $tijden)
                <tr>
                    <td class="border px-4 py-2">{{ __(date('l', strtotime($dag))) . ' ' . __($dag) }}</td>
                    <td class="border px-4 py-2">
                    @foreach($tijden as $tijd)
                        {{ date('H:i', strtotime($tijd->time_start)) }}u - {{ date('H:i', strtotime($tijd->time_end)) }}u<br>
                    @endforeach
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
    </div>
<div id="map" class="w-full sm:w-2/5 mt-4 h-64 sm:h-auto border shadow p-4 bg-white"></div>
</div>

    <div>
        <p class="text-lg mt-4">{!! nl2br(e($template_webpage?->content ?? '')) !!}</p>
    </div>

    <div class="w-full sm:w-3/5 mt-4">  @livewire('contact-form')</div>


</div>


<script>
    var map = L.map('map').setView([51.2194475, 4.4024643], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    L.marker([51.2194475, 4.4024643]).addTo(map)
        .bindPopup('<h3 class="text-xl">Huiskamer</h3>Dagschotelstraat 7<br>2000 Antwerpen')
        .openPopup();
</script>
