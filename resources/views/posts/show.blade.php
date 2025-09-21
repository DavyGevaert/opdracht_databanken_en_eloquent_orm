<x-layout title="details post">
    <div class="main">  

        <div class="card" style="margin-top: 20px;">
            
            <div class="card-header" style="background-color:white;">
                <h1>{{ ucfirst($post->title) }}</h1><p>Published on {{ date('F j, Y', strtotime($post->created_at)) }}</p>
            </div>
            <div class="card-body" style="background-color:whitesmoke;">
                <div class="card-text"><h3>Introduction</h3><p>{{ $post->introduction }}.</p></div>
            </div>
            <div class="card-footer text-muted" style="background-color:white;">
                {{ $post->content }}.
            </div>
            <br/>

        </div><!-- end class card -->

    </div><!-- end class main -->

    <br/>
    <a href="{{ route('PostsPage') }}" style="text-align: center; display:block;">Back to all posts &#129034;</a>
    <br/>
    <br/>
    <br/>
    
</x-layout>