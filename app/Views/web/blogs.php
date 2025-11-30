<style>
    .category-list .category img {
        object-fit: fill;
        padding: 15px 30px;
    }
    .blog-list li{
        list-style: disc;
        margin-bottom: 10px;
    }
    .blog-list{
        padding-left: 20px;
        font-size: 14px;
        color: #666;
    }
    .toplist{
       background: #fff;
       padding: 15px;
       border-radius: 3px;
    }
    .blog-head{
        padding: 10px 10px 0 10px;
        margin: 0 15px;
        font-size: 22px;
    }
    .posted{
        font-size: 15px;
        font-weight: 600;
        color: #666;
        padding: 0 30px;
        margin-bottom: 10px;
    }
    .category-list .category {
        font-family: 'ROBOTOLR'!important;
    }
    .share{
        padding: 5px 30px 20px;
    }
    .sh-icon{
        border: 1px solid #ccc;
        padding: 5px 10px;
    }
    .share i{
        margin-right: 7px;
    }
    .sh-icon:hover{
        text-decoration: none;
    }
    .pagecontents.single-blog{
        height: 55px;
        overflow: hidden;
        line-height: 27px;
    }
    .d-flex-between{
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .read-more{
        padding: 0 30px;
        margin-bottom: 20px;
        
    }
    .read-more a{
        background: #00a0dc;
        color: #fff;
        padding: 5px 10px;
        border-radius: 3px;
        text-decoration: none;
    }
    .category .cat-description{
        margin-bottom:10px;
    }
</style>
<div class="section-category-block">
  <div class="containers">
    <div class="row">
        <div class="col-md-12">          
            <div class="my-4">
                <h2 class="text-left">Blogs</h2>
             </div>
          </div>
     </div>
    <div class="row">
       <div class="col-md-9">
          
          <?=$blogs;?> 
          
          
       </div>
       <div class="col-md-3">
         <div class="toplist">
             <div class="main-search">
                  <input type="text" class="input-search-field" id="keyblog" placeholder="Search..."> 
                  <span class="input-search-field-icon"><i class='fa fa-search'></i></span>
              </div>
           <h5 class="text-left p-2">Recent Blogs</h5>
           <div class="content-carousel">
              <?=$topblogs;?> 
           </div>
           <h5 class="text-left p-2">Categories</h5>
           <div class="content-carousel">
              <ul class="blog-list">
					<li><a href="#">All Toys</a></li>
					<li><a href="#">Popular Toys</a></li>
					<li><a href="#">Toys & Games</a></li>
					<li><a href="#">Rideon & Cycles</a></li>
					<li><a href="#">Sports & Outdoor</a></li>
					<li><a href="#">Baby Gear & Utility</a></li>
					<li><a href="#">School & Travel</a></li>
					<li><a href="#">Gadgets</a></li>
					<li><a href="#">Nursery Rhymes</a></li>
				</ul>
           </div>
         </div>
       </div>
    </div>
   </div>
 </div>