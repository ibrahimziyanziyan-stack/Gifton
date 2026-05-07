<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StepUp Shoes - Premium Footwear for Everyone</title>
    <meta name="description" content="Shop the latest collection of men's, ladies', and kids' shoes at StepUp. Sneakers, formals, sports, sandals and more.">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <nav>
            <a href="#" class="logo">Step<span>Up</span>.</a>
            <ul class="nav-links">
                <li><a href="#mens">Men</a></li>
                <li><a href="#ladies">Ladies</a></li>
                <li><a href="#kids">Kids</a></li>
            </ul>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">🔥 New Collection 2026</div>
            <h1>Walk in Style.<br>Walk with StepUp.</h1>
            <p>Explore our curated collection of sneakers, formals, sports shoes, sandals and more for men, women & kids.</p>
            <a href="#mens" class="hero-btn">Shop Now →</a>
        </div>
    </section>

    <!-- CATEGORY FILTER -->
    <div class="filter-section">
        <div class="filter-bar">
            <button class="filter-btn active" data-filter="all">All Shoes</button>
            <button class="filter-btn" data-filter="sneaker">Sneakers</button>
            <button class="filter-btn" data-filter="formal">Formal</button>
            <button class="filter-btn" data-filter="sports">Sports</button>
            <button class="filter-btn" data-filter="casual">Casual</button>
            <button class="filter-btn" data-filter="sandal">Sandals</button>
            <button class="filter-btn" data-filter="boots">Boots</button>
        </div>
    </div>

    <main>

        <!-- ==================== MEN'S ==================== -->
        <section id="mens" class="category-section">
            <div class="section-header">
                <h2 class="category-title">Men's Collection</h2>
            </div>
            <div class="product-grid">

                <div class="product-card" data-type="sneaker">
                    <div class="product-image-wrap">
                        <span class="product-badge">Bestseller</span>
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=400&fit=crop" alt="Men's Red Runner" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Sneaker</span>
                        <h3 class="product-name">Red Runner Pro</h3>
                        <p class="product-desc">Lightweight running sneaker with air-cushion sole for maximum comfort.</p>
                        <div class="product-footer">
                            <span class="product-price">₹3,499 <span class="old-price">₹4,999</span></span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="formal">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1614252369475-531eba835eb1?w=600&h=400&fit=crop" alt="Men's Oxford" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Formal</span>
                        <h3 class="product-name">Classic Oxford Leather</h3>
                        <p class="product-desc">Handcrafted genuine leather formal shoe for office and occasions.</p>
                        <div class="product-footer">
                            <span class="product-price">₹5,999</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="sports">
                    <div class="product-image-wrap">
                        <span class="product-badge">New</span>
                        <img src="https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=600&h=400&fit=crop" alt="Men's Sports Shoe" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Sports</span>
                        <h3 class="product-name">AirFlex Basketball</h3>
                        <p class="product-desc">High-top basketball shoe with ankle support and grip sole.</p>
                        <div class="product-footer">
                            <span class="product-price">₹4,799</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="casual">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1603808033192-082d6919d3e1?w=600&h=400&fit=crop" alt="Men's Loafer" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Casual</span>
                        <h3 class="product-name">Suede Loafer</h3>
                        <p class="product-desc">Premium suede slip-on loafer for a relaxed yet refined look.</p>
                        <div class="product-footer">
                            <span class="product-price">₹3,299</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="sneaker">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?w=600&h=400&fit=crop" alt="Men's White Sneaker" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Sneaker</span>
                        <h3 class="product-name">Classic White Kick</h3>
                        <p class="product-desc">Minimal white leather sneaker — goes with everything.</p>
                        <div class="product-footer">
                            <span class="product-price">₹2,799</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="boots">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1608256246200-53e635b5b65f?w=600&h=400&fit=crop" alt="Men's Chelsea Boots" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Boots</span>
                        <h3 class="product-name">Chelsea Leather Boot</h3>
                        <p class="product-desc">Sleek ankle-height Chelsea boot in polished brown leather.</p>
                        <div class="product-footer">
                            <span class="product-price">₹6,499</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ==================== LADIES' ==================== -->
        <section id="ladies" class="category-section">
            <div class="section-header">
                <h2 class="category-title">Ladies' Collection</h2>
            </div>
            <div class="product-grid">

                <div class="product-card" data-type="sneaker">
                    <div class="product-image-wrap">
                        <span class="product-badge">Trending</span>
                        <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=600&h=400&fit=crop" alt="Ladies Sneaker" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Sneaker</span>
                        <h3 class="product-name">Pastel Wave Sneaker</h3>
                        <p class="product-desc">Trendy pastel sneaker with cloud-foam insole for everyday wear.</p>
                        <div class="product-footer">
                            <span class="product-price">₹2,999</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="formal">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=600&h=400&fit=crop" alt="Ladies Heels" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Formal</span>
                        <h3 class="product-name">Elegant Stiletto Heels</h3>
                        <p class="product-desc">Stunning pointed-toe heels with padded insole for parties.</p>
                        <div class="product-footer">
                            <span class="product-price">₹3,599</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="sandal">
                    <div class="product-image-wrap">
                        <span class="product-badge">Summer</span>
                        <img src="https://images.unsplash.com/photo-1603487742131-4160ec999306?w=600&h=400&fit=crop" alt="Ladies Sandal" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Sandal</span>
                        <h3 class="product-name">Strappy Wedge Sandal</h3>
                        <p class="product-desc">Comfortable wedge sandal with adjustable straps for summer days.</p>
                        <div class="product-footer">
                            <span class="product-price">₹1,899</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="casual">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1535043934128-cf0b28d52f95?w=600&h=400&fit=crop" alt="Ladies Flats" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Casual</span>
                        <h3 class="product-name">Ballet Comfort Flats</h3>
                        <p class="product-desc">Ultra-soft ballet flats ideal for daily wear and travel.</p>
                        <div class="product-footer">
                            <span class="product-price">₹1,599</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="sports">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1539185441755-769473a23570?w=600&h=400&fit=crop" alt="Ladies Running Shoe" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Sports</span>
                        <h3 class="product-name">FitRun Trainer</h3>
                        <p class="product-desc">Breathable mesh running shoe with shock-absorbing heel.</p>
                        <div class="product-footer">
                            <span class="product-price">₹3,199</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="boots">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1605812860427-4024433a70fd?w=600&h=400&fit=crop" alt="Ladies Ankle Boot" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Boots</span>
                        <h3 class="product-name">Suede Ankle Boot</h3>
                        <p class="product-desc">Chic ankle boot with block heel and side zipper closure.</p>
                        <div class="product-footer">
                            <span class="product-price">₹4,299</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ==================== KIDS' ==================== -->
        <section id="kids" class="category-section">
            <div class="section-header">
                <h2 class="category-title">Kids' Collection</h2>
            </div>
            <div class="product-grid">

                <div class="product-card" data-type="sneaker">
                    <div class="product-image-wrap">
                        <span class="product-badge">Popular</span>
                        <img src="https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=600&h=400&fit=crop" alt="Kids Sneaker" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Sneaker</span>
                        <h3 class="product-name">Playtime Velcro</h3>
                        <p class="product-desc">Easy-on velcro sneaker with non-slip sole for active kids.</p>
                        <div class="product-footer">
                            <span class="product-price">₹1,499</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="sports">
                    <div class="product-image-wrap">
                        <span class="product-badge">New</span>
                        <img src="https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?w=600&h=400&fit=crop" alt="Kids Sports Shoe" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Sports</span>
                        <h3 class="product-name">Junior Sprint</h3>
                        <p class="product-desc">Lightweight sports shoe designed for running and outdoor play.</p>
                        <div class="product-footer">
                            <span class="product-price">₹1,999</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="sandal">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1604001307862-2d953b875079?w=600&h=400&fit=crop" alt="Kids Sandal" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Sandal</span>
                        <h3 class="product-name">Summer Fun Sandal</h3>
                        <p class="product-desc">Colorful open-toe sandal with adjustable strap for summer.</p>
                        <div class="product-footer">
                            <span class="product-price">₹899</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="boots">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1603808033587-930be8428a96?w=600&h=400&fit=crop" alt="Kids Boots" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Boots</span>
                        <h3 class="product-name">Mini Explorer Boot</h3>
                        <p class="product-desc">Sturdy little boots for rainy days and outdoor adventures.</p>
                        <div class="product-footer">
                            <span class="product-price">₹2,199</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="casual">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1560769629-975ec94e6a86?w=600&h=400&fit=crop" alt="Kids Casual Shoe" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Casual</span>
                        <h3 class="product-name">Rainbow Canvas</h3>
                        <p class="product-desc">Fun multicolor canvas shoe that kids love to show off.</p>
                        <div class="product-footer">
                            <span class="product-price">₹1,299</span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-type="sneaker">
                    <div class="product-image-wrap">
                        <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=600&h=400&fit=crop" alt="Kids Glow Sneaker" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="product-category-tag">Sneaker</span>
                        <h3 class="product-name">Glow Runner</h3>
                        <p class="product-desc">Light-up LED sneaker with rechargeable glow sole.</p>
                        <div class="product-footer">
                            <span class="product-price">₹1,799 <span class="old-price">₹2,499</span></span>
                            <button class="btn-order">Order Now</button>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <!-- ORDER MODAL -->
    <div class="modal-overlay" id="orderModal">
        <div class="modal">
            <button class="close-btn">&times;</button>
            <h2>Place Your Order</h2>
            <p class="modal-shoe-info" id="display_shoe_name"></p>
            
            <form action="order.php" method="POST">
                <input type="hidden" name="shoe_name" id="shoe_name">
                <input type="hidden" name="shoe_price" id="shoe_price">
                
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
                </div>

                <div class="form-group">
                    <label for="size">Select Size (UK)</label>
                    <select id="size" name="size" required>
                        <option value="">-- Choose Size --</option>
                        <option value="3">UK 3</option>
                        <option value="4">UK 4</option>
                        <option value="5">UK 5</option>
                        <option value="6">UK 6</option>
                        <option value="7">UK 7</option>
                        <option value="8">UK 8</option>
                        <option value="9">UK 9</option>
                        <option value="10">UK 10</option>
                        <option value="11">UK 11</option>
                        <option value="12">UK 12</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="address">Shipping Address</label>
                    <input type="text" id="address" name="address" placeholder="Enter your full shipping address" required>
                </div>
                
                <button type="submit" class="btn-submit">Confirm Order →</button>
            </form>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <h3>StepUp.</h3>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Shop</h3>
                <ul>
                    <li><a href="#mens">Men's Shoes</a></li>
                    <li><a href="#ladies">Ladies' Shoes</a></li>
                    <li><a href="#kids">Kids' Shoes</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Categories</h3>
                <ul>
                    <li><a href="#">Sneakers</a></li>
                    <li><a href="#">Formal</a></li>
                    <li><a href="#">Sports</a></li>
                    <li><a href="#">Sandals</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Support</h3>
                <ul>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Shipping Policy</a></li>
                    <li><a href="#">Returns</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> StepUp Shoes. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
