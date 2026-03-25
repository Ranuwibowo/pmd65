<div class="m-19 bg-black">
    <div class="p-10 color-red">
        <p>{{$user->username}}</p>
    </div>
    <div class="p-10 color-red">
        <p>{{$user->email}}</p>
    </div>
    <div class="p-10 color-red">
        <p>{{$user->nomor_hp}}</p>
    </div>
    <div class="p-10 color-red">
        <p>{{$user->created_at->diffForHumans()}}</p>
    </div>
    <!-- It is not the man who has too little, but the man who craves more, that is poor. - Seneca -->
</div>
