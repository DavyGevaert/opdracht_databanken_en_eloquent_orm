<x-layout title="list posts">


<div class="main">

  <br/>

<h2>All posts</h2>

<br/>
<a href="{{ route('HomePage') }}">Back to home &#129034;</a>


    <div class="row">
      @foreach ($posts as $post)
      <div class="col-sm-4 d-flex align-items-stretch">
        <div class="card" style="margin-top: 20px;">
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
    <br/>
   {{ $posts->links() }}
  </div> <!-- end class main -->
  
<br/> 
</x-layout>