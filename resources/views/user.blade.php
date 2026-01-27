<div>
    <h1>Welocome userrrr alhamdulillah</h1>
    @auth
    <p>hi {{Auth::user()->name}}.</p> <br>
    <a href="{{route('logout')}}">logout</a>
    @else 
    @endauth

    
</div>
