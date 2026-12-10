<x-master-layout>
    @section('title', __('diesel.seo.pages.about_title'))
    @section('description', __('diesel.seo.pages.about_description'))
    @section('keywords', __('diesel.seo.keywords'))
    @section('canonical', url('/about-us'))
    <div class="content">
        <section class="parallax-section hero-section hidden-section" data-scrollax-parent="true">
            <div class="bg par-elem "  data-bg="https://restabook.kwst.net/dark/images/bg/12.jpg" data-scrollax="properties: { translateY: '30%' }"></div>
            <div class="overlay"></div>
            <div class="container_tmp">
                <div class="section-title">
                    <h4>Special menu offers.</h4>
                    <h2>Discover Our menu</h2>
                    <div class="dots-separator fl-wrap"><span></span></div>
                </div>
            </div>
            <div class="brush-dec"></div>
        </section>
    
        <section class="small-top-padding">
            <div class="brush-dec2 brush-dec_bottom"></div>
            <div class="container_tmp">
                <!--  hero-menu_header  end-->
                <div class="hero-menu single-menu  tabs-act fl-wrap">
                    <div class="gallery_filter-button btn">Show Filters <i class="fal fa-long-arrow-down"></i></div>
                    <!--  hero-menu_header-->
                    <div class="hero-menu_header fl-wrap gth">
                        <ul class="tabs-menu  no-list-style">
                            <li class="current"><a href="#tab-1"><span>01.</span>Main dishes</a></li>
                            <li><a href="#tab-2"><span>02.</span>Starter</a></li>
                            <li><a href="#tab-3"><span>03.</span>Desserts</a></li>
                            <li><a href="#tab-4"><span>04.</span>Sea Food</a></li>
                            <li><a href="#tab-5"><span>05.</span>Drinks</a></li>
                        </ul>
                    </div>
                    <!--  hero-menu_header  end-->
                    <!--  hero-menu_content   -->
                    <div class="hero-menu_content fl-wrap">
                        <div class="tabs-container">
                            <div class="tab">
                                <!--tab -->
                                <div id="tab-1" class="tab-content first-tab">
                                    <!-- hero-menu-item-->
                                    <div class="hero-menu-item">
                                        <a href="https://restabook.kwst.net/dark/images/menu/1.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/1.jpg" alt=""></a>
                                        <div class="hero-menu-item-title fl-wrap">
                                            <h6>Soft shell crab</h6>
                                            <div class="hmi-dec"></div>
                                            <span class="hero-menu-item-price">$29</span>
                                            <div class="add_cart">Añadir al carrito</div>
                                        </div>
                                        <div class="hero-menu-item-details">
                                            <p>Seasoned with an herb crust, served with au jus and handcarved to order.</p>
                                        </div>
                                    </div>
                                    <!-- hero-menu-item end-->  
                                    <!-- hero-menu-item-->
                                    <div class="hero-menu-item">
                                        <a href="https://restabook.kwst.net/dark/images/menu/2.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/2.jpg" alt=""></a>
                                        <div class="hero-menu-item-title fl-wrap">
                                            <h6>Miso chicken</h6>
                                            <div class="hmi-dec"></div>
                                            <span class="hero-menu-item-price">$19</span>
                                            <div class="add_cart">Añadir al carrito</div>
                                        </div>
                                        <div class="hero-menu-item-details">
                                            <p>Our tender, juicy filet paired with a steamed lobster tail. Served with your choice of signature potato and one freshly made side.
                                            </p>
                                        </div>
                                    </div>
                                    <!-- hero-menu-item end-->                                                           
                                    <!-- hero-menu-item-->
                                    <div class="hero-menu-item">
                                        <a href="https://restabook.kwst.net/dark/images/menu/3.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/3.jpg" alt=""></a>
                                        <div class="hero-menu-item-title fl-wrap">
                                            <h6>Fish pie</h6>
                                            <div class="hmi-dec"></div>
                                            <span class="hero-menu-item-price">$12</span>
                                            <div class="add_cart">Añadir al carrito</div>
                                        </div>
                                        <div class="hero-menu-item-details">
                                            <p>Integer nec lacinia arcu, vel rhoncus leo aliquet.</p>
                                        </div>
                                    </div>
                                    <!-- hero-menu-item end-->                                                           
                                    <!-- hero-menu-item-->
                                    <div class="hero-menu-item">
                                        <a href="https://restabook.kwst.net/dark/images/menu/4.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/4.jpg" alt=""></a>
                                        <div class="hero-menu-item-title fl-wrap">
                                            <h6>Garden salad</h6>
                                            <div class="hmi-dec"></div>
                                            <span class="hero-menu-item-price">$9</span>
                                            <div class="add_cart">Añadir al carrito</div>
                                        </div>
                                        <div class="hero-menu-item-details">
                                            <p>Pellentesque eros mi, faucibus tempor scelerisque nec, efficitur nec nunc. </p>
                                        </div>
                                    </div>
                                    <!-- hero-menu-item end-->
                                    <!-- hero-menu-item-->
                                    <div class="hero-menu-item">
                                        <a href="https://restabook.kwst.net/dark/images/menu/5.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/5.jpg" alt=""></a>                                                        
                                        <div class="hero-menu-item-title fl-wrap">
                                            <h6>Victoria's Filet Mignon</h6>
                                            <div class="hmi-dec"></div>
                                            <span class="hero-menu-item-price">$49</span>
                                            <div class="add_cart">Añadir al carrito</div>
                                        </div>
                                        <div class="hero-menu-item-details">
                                            <p>Usce tempus tempus maximus volutpat</p>
                                        </div>
                                    </div>
                                    <!-- hero-menu-item end-->                                                                                                                  
                                    <!-- hero-menu-item-->
                                    <div class="hero-menu-item">
                                        <a href="https://restabook.kwst.net/dark/images/menu/6.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/6.jpg" alt=""></a>                                                        
                                        <div class="hero-menu-item-title fl-wrap">
                                            <h6>Salmon Riverland</h6>
                                            <div class="hmi-dec"></div>
                                            <span class="hero-menu-item-price">$105</span>
                                            <div class="add_cart">Añadir al carrito</div>
                                        </div>
                                        <div class="hero-menu-item-details">
                                            <p>Fusce a tellus tellus. Praesent neque arcu, efficitur sit amet</p>
                                        </div>
                                    </div>
                                    <!-- hero-menu-item end-->                                                         
                                    <!-- hero-menu-item-->
                                    <div class="hero-menu-item">
                                        <a href="https://restabook.kwst.net/dark/images/menu/7.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/7.jpg" alt=""></a>                                                        
                                        <div class="hero-menu-item-title fl-wrap">
                                            <h6>Prime Cuts of Beef</h6>
                                            <div class="hmi-dec"></div>
                                            <span class="hero-menu-item-price">$34</span>
                                            <div class="add_cart">Añadir al carrito</div>
                                        </div>
                                        <div class="hero-menu-item-details">
                                            <p>Pellentesque eros mi, faucibus tempor scelerisque nec, efficitur nec nunc.</p>
                                        </div>
                                    </div>
                                    <!-- hero-menu-item end-->                                                                                                                  
                                    <!-- hero-menu-item-->
                                    <div class="hero-menu-item">
                                        <a href="https://restabook.kwst.net/dark/images/menu/8.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/8.jpg" alt=""></a>                                                        
                                        <div class="hero-menu-item-title fl-wrap">
                                            <h6>Slow-Roasted Prime Rib</h6>
                                            <div class="hmi-dec"></div>
                                            <span class="hero-menu-item-price">$52</span>
                                            <div class="add_cart">Añadir al carrito</div>
                                        </div>
                                        <div class="hero-menu-item-details">
                                            <p>Fusce a tellus tellus. Praesent neque arcu, efficitur sit amet</p>
                                        </div>
                                    </div>
                                    <!-- hero-menu-item end-->                                                         
                                </div>
                                <!--tab end -->
                                <!--tab 2-->
                                <div class="tab">
                                    <div id="tab-2" class="tab-content">
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/9.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/9.jpg" alt=""></a>
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Fried Potatoes</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$29</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Granny help you treat yourself with a different meal everyday</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->  
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/10.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/10.jpg" alt=""></a>                                                        
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Doner Burger</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$19</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Etiam tempus felis eros, id lobortis turpis</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->                                                           
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/3.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/3.jpg" alt=""></a>                                                        
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Steak Filet</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$12</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Granny help you treat yourself with a different meal everyday</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->                                                           
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/8.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/8.jpg" alt=""></a>                                                        
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Cayenne Shrimp</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$37</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Cum sociis natoque penatibus et magnis</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->                                                            
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/2.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/2.jpg" alt=""></a>                                                        
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Meatball tagliatelle</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$22</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Etiam fermentum justo nec auctor pretium</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->   
                                    </div>
                                </div>
                                <!--tab end -->
                                <!--tab 3-->
                                <div class="tab">
                                    <div id="tab-3" class="tab-content">
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/10.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/10.jpg" alt=""></a>                                                        
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Soft shell crab</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$29</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Granny help you treat yourself with a different meal everyday</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->  
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/7.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/7.jpg" alt=""></a>                                                         
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Tarte Tatin</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$25</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Etiam tempus felis eros, id lobortis turpis</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->                                                           
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/9.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/9.jpg" alt=""></a>                                                        
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Creme Brulee</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$64</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>usce tempus tempus maximus volutpat</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->                                                           
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/4.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/4.jpg" alt=""></a>                                                         
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Lemon Meringue</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$12</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>usce tempus tempus maximus volutpat</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->                                                            
                                    </div>
                                </div>
                                <!--tab end -->                                                    
                                <!--tab 4-->
                                <div class="tab">
                                    <div id="tab-4" class="tab-content">
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/1.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/1.jpg" alt=""></a>
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Lobster with melted mozarella</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$36</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Granny help you treat yourself with a different meal everyday</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->  
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/2.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/2.jpg" alt=""></a>
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Butterfly fried shrimps platter</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$98</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Etiam tempus felis eros, id lobortis turpis</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/8.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/8.jpg" alt=""></a>
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Filet De Saumon</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$156</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Granny help you treat yourself with a different meal everyday</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->  
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/5.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/5.jpg" alt=""></a>
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Chapel Down</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$18</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Etiam tempus felis eros, id lobortis turpis</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end--> 													
                                    </div>
                                </div>
                                <!--tab end -->                                                     
                                <!--tab 5-->
                                <div class="tab">
                                    <div id="tab-5" class="tab-content">
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/2.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/2.jpg" alt=""></a>
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Kiwi Coctail</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$12</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Granny help you treat yourself with a different meal everyday</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->  
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/5.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/5.jpg" alt=""></a>
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Summer Beer</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$21</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>Etiam tempus felis eros, id lobortis turpis</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->                                                           
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/6.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/6.jpg" alt=""></a>
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Red Mojitos</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$17</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>usce tempus tempus maximus volutpat</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end-->                                                           
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/9.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/9.jpg" alt=""></a>
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Cabernet Sauvignon</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$40</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>usce tempus tempus maximus volutpat</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end--> 
                                        <!-- hero-menu-item-->
                                        <div class="hero-menu-item">
                                            <a href="https://restabook.kwst.net/dark/images/menu/1.jpg" class="hero-menu-item-img image-popup"><img src="https://restabook.kwst.net/dark/images/menu/thumbnails/1.jpg" alt=""></a>
                                            <div class="hero-menu-item-title fl-wrap">
                                                <h6>Italian Soup</h6>
                                                <div class="hmi-dec"></div>
                                                <span class="hero-menu-item-price">$11</span>
                                                <div class="add_cart">Añadir al carrito</div>
                                            </div>
                                            <div class="hero-menu-item-details">
                                                <p>usce tempus tempus maximus volutpat</p>
                                            </div>
                                        </div>
                                        <!-- hero-menu-item end--> 													
                                    </div>
                                </div>
                                <!--tab end -->                                                    
                            </div>
                            <!--tabs end -->
                        </div>
                    </div>
                    <!--  hero-menu_content end  -->
                </div>
                <!--  hero-menu  end-->                                
                <div class="clearfix"></div>
                <div class="bold-separator bold-separator_dark"><span></span></div>
                <div class="clearfix"></div>
                <a href="#" class="btn  ">Download menu in PDF<i class="fal fa-long-arrow-right"></i></a>                       
            </div>
            <div class="section-bg">
                <div class="bg"  data-bg="https://restabook.kwst.net/dark/images/bg/dec/section-bg.png"></div>
            </div>
        </section>
    </div>

    @push('scripts')
        {{-- <script>
            alert('hol amdans')
        </script> --}}
    @endpush
</x-master-layout>