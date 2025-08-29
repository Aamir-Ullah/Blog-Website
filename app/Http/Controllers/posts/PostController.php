<?php

namespace App\Http\Controllers\posts;

use App\Http\Controllers\Controller;
use App\Models\Post\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){
        // First section 
        $posts = Post::orderBy('id', 'asc')->take(5)->get();
        $leftPosts = $posts->slice(0, 2);
        $centerPost = $posts->slice(2, 1);
        $rightPosts = $posts->slice(3, 2);

        // Business Category Section
        $Business=Post::where('category','Business')->take(2)->orderBy('created_at','desc')->get();
        $excludedIds=$Business->pluck('id');
        $Business1=Post::where('category','Business')->whereNotIn('id',$excludedIds)->take(3)->orderBy('created_at','desc')->get();
     
        // Grabbing more four Posts of Business Category
        $excludedIds = $excludedIds->merge($Business1->pluck('id'));
        $Bunsiness2=Post::where('category','Business')->whereNotIn('id',$excludedIds)->take(4)->orderBy('created_at','desc')->get();

        // geting data of first 3 calcture category 
        $culture=Post::where('category','Culture')->take(2)->orderBy('created_at','desc')->get();
        $excludedId=$culture->pluck('id');
        $culture1=Post::where('category','Culture')->whereNotIn('id',$excludedId)->orderBy('created_at')->take(3)->get();

        // grabing data of Politics
        $postsPolitic=Post::where('category','Politics')->take(9)->orderBy('created_at','desc')->get();
        // grabing data for tavel
        $postsTravel=Post::where('category','Travel')->take(1)->orderBy('created_at','desc')->get();
        $excludedId=$postsTravel->pluck('id');
        $postsTravel1=Post::where('category','Travel')->whereNotIn('id',$excludedId)->orderBy('created_at')->take(1)->get();
        $excludedId= $excludedId->merge($postsTravel1->pluck('id'));
        $postsTravel2=Post::where('category','Travel')->whereNotIn('id',$excludedId)->orderBy('created_at')->take(2)->get();
        return view('posts.index',compact('leftPosts','centerPost','rightPosts','Business','Business1','Bunsiness2','culture','culture1','postsPolitic','postsTravel','postsTravel1','postsTravel2'));
    }

    public function single(Request $request,$post_id){
        $post=Post::find($post_id);
        
        $user=User::find($post->user_id);

        $popPosts=Post::take(3)->orderBy('created_at','desc')->get();
        
        return view('posts.single',compact('post','user','popPosts'));
    }
}
