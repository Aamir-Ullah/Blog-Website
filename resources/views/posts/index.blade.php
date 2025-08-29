@extends('layouts.app')
@section('content')

	<!-- Start retroy layout blog posts -->
	<section class="section bg-light">
		<div class="container">
			<div class="row align-items-stretch retro-layout">
				<div class="col-md-4">
					@foreach ($leftPosts as $left)	
					<a href="{{ route('posts.single',$left->id) }}" class="h-entry mb-30 v-height gradient">

						<div class="featured-img" style="background-image: url('{{ asset("assets/images/" . $left->image ) }}');"></div>

						<div class="text">
							<span class="date">{{ $left->created_at }}</span>
							<h2>{{ substr($left->title ,0 ,32)}}</h2>
						</div>
					</a>
					@endforeach
				</div>
				<div class="col-md-4">
					
					@foreach ($centerPost as $center)
						<a href="{{ route('posts.single'  , $center->id) }}" class="h-entry img-5 h-100 gradient">

							<div class="featured-img" style="background-image: url('{{ asset("assets/images/"  . $center->image) }}');"></div>

							<div class="text">
								<span class="date">{{ $center->created_at }}</span>
								<h2>{{ substr( $center->title,0,32) }}</h2>
							</div>
						</a>
					@endforeach
					
				</div>
				<div class="col-md-4">
					@foreach($rightPosts as $right)
					<a href="{{ route('posts.single' , $right->id)  }}" class="h-entry mb-30 v-height gradient">
						<div class="featured-img" style="background-image: url('{{ asset("assets/images/" . $right->image ) }}');"></div>
						<div class="text">
							<span class="date">{{ $right->created_at }}</span>
							<h2>{{ substr($right->title,0,32) }}</h2>
						</div>
					</a>
					@endforeach
				</div>
			</div>
		</div>
	</section>
	<!-- End retroy layout blog posts -->

	<!-- Start posts-entry -->
	<section class="section posts-entry">
		<div class="container">
			<div class="row mb-4">
				<div class="col-sm-6">
					<h2 class="posts-entry-title">Business</h2>
				</div>
				<div class="col-sm-6 text-sm-end"><a href="category.html" class="read-more">View All</a></div>
			</div>
			<div class="row g-3">
				<div class="col-md-9">
					<div class="row g-3">
						@foreach ($Business as $bus)
						<div class="col-md-6">
							<div class="blog-entry">
								<a href="{{ route('posts.single',$bus->id) }}" class="img-link">
									<img src="{{ asset('assets/images/'. $bus->image) }}" alt="Image" class="img-fluid">
								</a>
								<span class="date">{{ $bus->created_at}}</span>
								<h2><a href="{{ route('posts.single',$bus->id) }}">{{$bus->title}}</a></h2>
								<p>{{$bus->description}}</p>
								<p><a href="{{ route('posts.single',$bus->id) }}" class="btn btn-sm btn-outline-primary">Read More</a></p>
							</div>
						</div>
						@endforeach
					</div>
				</div>
				<div class="col-md-3">
					<ul class="list-unstyled blog-entry-sm">
						 @foreach ($Business1 as $sub_business)
						<li>
							<span class="date">{{ $sub_business->created_at }}</span>
							<h3><a href="{{ route('posts.single',$sub_business->id)}}">{{ $sub_business->title }}</a></h3>
							<p>{{ $sub_business->description }}</p>
							<p><a href="{{ route('posts.single',$sub_business->id) }}" class="read-more">Continue Reading</a></p>
						</li>
						@endforeach
					</ul>
				</div>
			</div>
		</div>
	</section>
	<!-- End posts-entry -->

	<!-- Start posts-entry -->
	<section class="section posts-entry posts-entry-sm bg-light">
		<div class="container">
			<div class="row">
                 @foreach ($Bunsiness2 as $sub_business1)
				 <div class="col-md-6 col-lg-3">
					 <div class="blog-entry">
						 <a href="single.html" class="img-link">
							 <img src="{{asset('assets/images/' . $sub_business1->image)}}" alt="Image" class="img-fluid">
						 </a>
						 <span class="date">{{ $sub_business1->created_at }}</span>
						 <h2><a href="single.html">{{ $sub_business1->title }}</a></h2>
						 <p>{{ $sub_business1->description }}</p>
						 <p><a href="{{ route('posts.single',$sub_business1->id) }}" class="read-more">Continue Reading</a></p>
					 </div>
				 </div>
				 @endforeach
			</div>
		</div>
	</section>
	<!-- End posts-entry -->

	<!-- Start posts-entry -->
	<section class="section posts-entry">
		<div class="container">
			<div class="row mb-4">
				<div class="col-sm-6">
					<h2 class="posts-entry-title">Culture</h2>
				</div>
				<div class="col-sm-6 text-sm-end"><a href="category.html" class="read-more">View All</a></div>
			</div>
			<div class="row g-3">
				<div class="col-md-9 order-md-2">
					<div class="row g-3">
						@foreach ($culture as $cal)
							<div class="col-md-6">
								<div class="blog-entry">
									<a href="{{ route('posts.single',$cal->id) }}" class="img-link">
										<img src="{{ asset('assets/images/'. $cal->image) }}" alt="Image" class="img-fluid">
									</a>
									<span class="date">{{ $cal->created_at }}</span>
									<h2><a href="{{ route('posts.single',$cal->id) }}">{{ $cal->title }}</a></h2>
									<p>{{ $cal->description }}</p>
									<p><a href="{{ route('posts.single',$cal->id) }}" class="btn btn-sm btn-outline-primary">Read More</a></p>
								</div>
							</div>
						@endforeach
					</div>
				</div>
				<div class="col-md-3">
					<ul class="list-unstyled blog-entry-sm">
						@foreach ($culture1 as $cul1)	
						<li>
							<span class="date">{{ $cul1->created_at }}</span>
							<h3><a href="{{ route('posts.single',$cul1->id) }}">{{ $cul1->title }}</a></h3>
							<p>{{ $cul1->description }}</p>
							<p><a href="{{ route('posts.single',$cul1->id) }}" class="read-more">Continue Reading</a></p>
						</li>
						@endforeach
					</ul>
				</div>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container">

			<div class="row mb-4">
				<div class="col-sm-6">
					<h2 class="posts-entry-title">Politics</h2>
				</div>
				<div class="col-sm-6 text-sm-end"><a href="category.html" class="read-more">View All</a></div>
			</div>

			<div class="row">
				@foreach ($postsPolitic as $post)
					<div class="col-lg-4 mb-4">
						<div class="post-entry-alt">
							<a href="{{ route('posts.single',$post->id) }}" class="img-link"><img src="{{ asset('assets/images/' . $post->image . '') }}" alt="Image" class="img-fluid"></a>
							<div class="excerpt">
								<h2><a href="{{ route('posts.single',$post->id) }}">{{ $post->title }}</a></h2>
								<div class="post-meta align-items-center text-left clearfix">
									{{-- <figure class="author-figure mb-0 me-3 float-start"><img src="images/person_1.jpg" alt="Image" class="img-fluid"></figure> --}}
									<span class="d-inline-block mt-1">By <a href="{{ route('posts.single',$post->id) }}">{{ $post->user_name }}</a></span>
									<span>&nbsp;-&nbsp; {{ $post->created_at }}</span>
								</div>
								<p>{{ $post->description }}</p>
								<p><a href="{{ route('posts.single',$post->id) }}" class="read-more">Continue Reading</a></p>
							</div>
						</div>
					</div>
				@endforeach
			</div>
		</div>
	</section>

	<div class="section bg-light">
		<div class="container">

			<div class="row mb-4">
				<div class="col-sm-6">
					<h2 class="posts-entry-title">Travel</h2>
				</div>
				<div class="col-sm-6 text-sm-end"><a href="category.html" class="read-more">View All</a></div>
			</div>

			<div class="row align-items-stretch retro-layout-alt">
                @foreach ($postsTravel as $post)
					<div class="col-md-5 order-md-2">
						<a href="{{ route('posts.single',$post->id) }}" class="hentry img-1 h-100 gradient">
							<div class="featured-img" style="background-image: url('{{asset("assets/images/". $post->image ."")}}');"></div>
							<div class="text">
								<span>{{ $post->created_at }}</span>
								<h2>{{ $post->title }}</h2>
							</div>
						</a>
					</div>
				@endforeach

				<div class="col-md-7">
                    @foreach ($postsTravel1 as $post)
						<a href="{{ route('posts.single',$post->id) }}" class="hentry img-2 v-height mb30 gradient">
							<div class="featured-img" style="background-image: url('{{asset("assets/images/".$post->image."")}}');"></div>
							<div class="text text-sm">
								<span>{{ $post->created_at}}</span>
								<h2>{{ $post->title }}</h2>
							</div>
						</a>
					@endforeach

					<div class="two-col d-block d-md-flex justify-content-between">
						@foreach ($postsTravel2 as $post)
							<a href="{{ route('posts.single',$post->id) }}" class="hentry v-height img-2 gradient">
								<div class="featured-img" style="background-image: url('{{asset("assets/images/".$post->image."")}}');"></div>
								<div class="text text-sm">
									<span>{{ $post->created_at }}</span>
									<h2>{{ $post->title }}</h2>
								</div>
							</a>
						@endforeach
					</div>  

				</div>
			</div>

		</div>
	</div>

@endsection