<x-layout title="featured and recent posts">

<div class="main">

  <br/>

  <h2>Featured Post</h2>

  <br/>
  <div class="card">
    <img class="card-img-top" src="https://placehold.co/800x400/png" alt="Card image cap">
    <div class="card-body">
      <h5 class="card-title">{{ ucfirst($featured->title) }}</h5>
      <p class="card-text">{{ $featured->introduction }}.</p>
      <a href="/posts/{{ $featured->id }}" style="text-decoration: none;">Read more &#129034;</a>
    </div>
  </div>

  <br/>
  <br/>



  <h2>Recent Posts <a href="{{ route('PostsPage') }}" style="font-size:medium;">View all posts &#129034;</a></h2>
     
  <br/>

    
    <div class="row">
      @foreach ($recentPosts as $post)
      <div class="col-sm-4 d-flex align-items-stretch">
        <div class="card">
          <img class="card-img-top" src="https://placehold.co/400x200/png" alt="Card image cap">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">{{ ucfirst($post->title) }}</h5>
              <p class="card-text">{{ $post->introduction }}.</p>
              <a href="/posts/{{ $post->id }}" class="card-link mt-auto" style="text-decoration: none;">Read more &#129034;</a>
            </div><!-- end class card-body -->

        </div><!-- end class card -->

      </div><!-- end class col -->
      @endforeach
    </div><!-- end class row -->

  </div> <!-- end class main -->

<br/> 
</x-layout>

