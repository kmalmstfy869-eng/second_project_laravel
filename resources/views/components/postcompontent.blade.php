  <article class="post-grid mb-5">
      <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
          <img src="{{ $image ?? asset('images/defaulet.jpg') }}" alt="" class="img-fluid w-100">
      </a>
      <span class="letter-spacing cat-name font-extra text-uppercase font-sm text-color ">{{ $title1 }}</span>
      <h3 class="post-title mt-1"><a href="{{ route('blog') }}">{{ $date }}</a></h3>

      <span class="text-muted letter-spacing text-uppercase font-sm">{{ $title2 }}</span>
      <div class="post-content mt-4">
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto
              quaerat necessitatibus tenetur ratione eius numquam!</p>

          <a href="{{ route('blog') }}" class="btn btn-grey mt-3"> read more</a>
      </div>
  </article>
