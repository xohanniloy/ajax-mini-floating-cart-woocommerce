<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://sharabindu.com
 * @since      2.0.10
 *
 * @package    mini-cart-for-ajax
 * @subpackage mini-cart-for-ajax/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    mini-cart-for-ajax
 * @subpackage mini-cart-for-ajax/public
 * @author     Sharabindu Bakshi <plugins@sharabindu.com>
 */

class MCFWC_cartFrontend
{
    function __construct()
    { 
        add_filter('woocommerce_add_to_cart_fragments', array(
            $this,'add_to_cart_fragments'), 10, 1);

        add_filter('woocommerce_update_order_review_fragments', array($this,'add_to_cart_fragments'), 10, 1);       

        add_action('wp_ajax_remove_item', array(
            $this,'cart_remove_item'));
        add_action('wp_ajax_nopriv_remove_item', array(
            $this,'cart_remove_item'));

        add_action('wp_ajax_whmc_sal_add_to_cart',array($this, 'add_to_cart'));  
        add_action('wp_ajax_nopriv_whmc_sal_add_to_cart', array($this, 'add_to_cart')); 

        add_action('wp_ajax_get_refresh_fragments', array(
            $this,
            'get_refreshed_fragments'
        ));
        add_action('wp_ajax_nopriv_get_refresh_fragments', array(
            $this,
            'get_refreshed_fragments'
        ));
        
        // Add quantity update AJAX handlers
        add_action('wp_ajax_whmc_update_cart_quantity', array($this, 'whmc_handle_cart_quantity_update'));
        add_action('wp_ajax_nopriv_whmc_update_cart_quantity', array($this, 'whmc_handle_cart_quantity_update'));
        
        // Add scripts for quantity functionality
        add_action('wp_footer', array($this, 'whmc_add_quantity_scripts'));
    }
 
    /* Add to cart is performed by woocommerce as 'add-to-cart' is passed */
    public function add_to_cart()
    {
        $nonce = wp_create_nonce( 'whmc-nonce' );
      if ( ! wp_verify_nonce( $nonce, 'whmc-nonce' ) ) return;
        if (!isset($_POST['add-to-cart'])) {
            return;
        }
        do_action('woocommerce_ajax_added_to_cart', intval($_POST['add-to-cart']));

        $this->get_refreshed_fragments();
    }
    
    function ssotices_html()
    {
        do_action('woocommerce_check_cart_items');

        //Add WC notices
        $wc_notices = wc_get_notices('error');
        $wc_noticesa = wc_get_notices('success');
        $notce = '';
        if ($wc_notices && !$wc_noticesa) {
            foreach ($wc_notices as $wc_notice) {
                $notce .= '<div class="whm-cp-error-notice">' . $wc_notice['notice'] . '</div>';
                wc_clear_notices();
            }
        }
        if ($wc_noticesa) {
            foreach ($wc_noticesa as $wc_notices) {
                $notce .= '<div class="whm-cp-error-success"><i class="whmcgg-check-o"></i>' . $wc_notices['notice'] . '</div>';
                wc_clear_notices();
            }
        }

        return $notce;
    }

    public function add_to_cart_fragments($fragments)
    {
        require WHMC_LIGHT_PATH . 'admin/partials/whmc-data.php';
        $ssotices_html = $this->ssotices_html();

            WC()->cart->calculate_totals();
            WC()->cart->maybe_set_cart_cookies();
            global $woocommerce;
            ob_start();?>
        <div class="whmc-cart-item-wrap">
            <?php
            if (!WC()->cart->is_empty()) {?>
                <div class="whmc-mini-cart">
                <?php $items = WC()->cart->get_cart();
                        foreach ($items as $itemKey => $itemVal) {?>
                            <div class="whmc-cart-items" data-itemId="<?php echo esc_attr($itemVal['product_id']);?>" data-cKey="<?php
                                    echo esc_attr($itemVal['key']);?>">
                                        <div class="whmc-cart-items-inner xxx33">
                                            <?php
                                            $product = apply_filters("woocommerce_cart_item_product", $itemVal["data"], $itemVal, $itemKey);
                                            $product_id = apply_filters("woocommerce_cart_item_product_id", $itemVal["product_id"], $itemVal, $itemKey);
                                            $product_permalink = apply_filters("woocommerce_cart_item_permalink", $product->is_visible() ? $product->get_permalink($itemVal) : "", $itemVal, $itemKey);
                                            $product_name = $product->get_name();
                                            if ($product->get_type() === "variation") {
                                                $productname = $product->get_title();
                                                $itemVal["data"]->set_name($product->get_title());
                                            } else {
                                                $productname = apply_filters("woocommerce_cart_item_name", $product_name, $itemVal, $itemKey);
                                            }
                                            $product_meta = wc_get_formatted_cart_item_data($itemVal);
                                            ?>
                                            
                                            <div class="whmimagewrapper">
                                            <div class="whmcremovesd">
                                            <div class="wc_remove_btn">
                                            <?php echo wp_kses_post(apply_filters('woocommerce_cart_item_remove_link', sprintf('<a href="%s" class="whmc-remove"  aria-label="%s" data-cart_item_id="%s" data-cart_item_sku="%s" data-cart_item_key="%s"><span class="icon_cancel-circle"></span></a>', esc_url(wc_get_cart_remove_url($itemKey)), esc_html__('Remove this item', 'mini-cart-for-ajax'), esc_attr($product_id), esc_attr($product->get_sku()), esc_attr($itemKey)), esc_attr($itemKey))); ?>
                                            </div></div>

                                                <div class="cart_image_iem"><?php echo wp_kses_post($product->get_image('thumbnail'));
                                                    ?></div>
                                            </div>
                                            
                                                <div class="whmc-item-desc">
                                            <div class="whmcitemprem">
                                                <div class="cart-item-data-field" >
                                                    <a href="<?php echo esc_url($product_permalink); ?>"><?php echo wp_kses_post($productname) . wp_kses_post($product_meta); ?>
                                                    </a>
                                                    <div>
                                                        <?php
                                                        $product_price = apply_filters("woocommerce_cart_item_price", WC()->cart->get_product_price($product), $itemVal, $itemKey);
                                                        echo wp_kses_post($product_price);
                                                        ?>
                                                    </div>
                                                </div>

                                            <div class="whmc-item-price">
                                                <?php
                                                $wc_product = $itemVal["data"];
                                                $product_price = apply_filters("woocommerce_cart_item_price", WC()->cart->get_product_price($product), $itemVal, $itemKey);
                                                if ($whmcpricesty == "price") {
                                                    echo wp_kses_post($product_price);
                                                }
                                                if ($whmcpricesty == "deprice") {
                                                    $slashed_price = $itemVal["data"]->get_price_html();
                                                    $is_on_sale = $itemVal["data"]->is_on_sale();
                                                    if ($is_on_sale) {
                                                        echo wp_kses_post($slashed_price);
                                                    } else {
                                                        echo wp_kses_post($product_price);
                                                    }
                                                }
                                                if ($whmcpricesty == "qty") {
                                                    echo wp_kses_post(apply_filters("woocommerce_widget_cart_item_quantity", '<span class="quantity">' . sprintf("%s &times; %s", $itemVal["quantity"], $product_price) . "</span>", $itemVal, $itemKey));
                                                }
                                                if ($whmcpricesty == "subtotal") {
                                                    echo wp_kses_post(WC()->cart->get_product_subtotal($wc_product, $itemVal["quantity"]));
                                                }
                                                ?>
                                            </div>
                                            </div>

                                            <!-- shahadat start - Quantity Controls -->
                                            <div class="whmc-item-qty" data-cart-key="<?php echo esc_attr($itemKey); ?>">
                                                <span class="whmc-qty-minus whmc-qty-chng icon_minus">-</span>
                                                <input type="number" 
                                                    name="whmc-qty-input" 
                                                    class="whmc-qty" 
                                                    step="1" 
                                                    min="1" 
                                                    max="<?php echo esc_attr($product->get_stock_quantity() ? $product->get_stock_quantity() : 999); ?>" 
                                                    value="<?php echo esc_attr($itemVal['quantity']); ?>" 
                                                    data-cart-key="<?php echo esc_attr($itemKey); ?>" 
                                                    inputmode="numeric">
                                                <span class="whmc-qty-plus whmc-qty-chng icon_plus">+</span>
                                                <div class="whmc-qty-loader">
                                                    <div class="whmc-spinner"></div>
                                                </div>
                                            </div>
                                            <!-- shahadat end -->

                                                </div>

                                        </div> <!-- whmc-cart-items-inner -->
                            </div> <!-- whmc-cart-items -->
                            <?php
                        }?>
                </div> 
                    <?php
            } else {
                ?>
                <div class="whmc-empty-cart">
                    <style>.whmtopcatrs{opacity:0}</style>
                    <div class="whmrmtycart-zero-state">
                        <div class="whmrmtycart-icon-cart">

                        <?php 
                        if($choosetyps == 'icon') {?>
                        <i class="<?php echo esc_attr($emptyicons); ?>" style="color: <?php echo esc_attr($emptyicclr);?>"></i>
                        <?php } ?>
                        </div>
                            <div class="whmrmtycart-zero-state-title"><?php echo esc_html($whmx_no_cart_text_value);?></div>
                            <div class="whmrmtycart-zero-state-text"><?php echo esc_html($whmcfillcart);?></div>
                            <a href="<?php echo esc_url(wc_get_page_permalink( 'shop' )) ?>" class="whmrmtycart-button" style="background:<?php echo esc_attr($whmcemptyspbtbg)?>;
                        color:<?php echo esc_attr($whmcemptyspbtclr)?>;border-radius:<?php echo esc_attr($whmcemptyspbris)?>px;"><?php echo esc_html($whmcemptyshopbrn);?></a>
                    </div>

                </div>
                <?php
            }
            ?>
        </div>

        <?php
            
            $cart_body_contents                   = ob_get_clean();
            $fragments['div.whmc-cart-item-wrap'] = $cart_body_contents;

        $fragments['span.cart_count_total'] = '<span class="cart_count_total">' .wc_price(WC()->cart->cart_contents_total) . '</span>';
            
            $fragments[".whmc-single-notice"] = '<div class="whmc-single-notice">' . $ssotices_html . '</div>';
            // Update subtotal Amount
            $get_totals                             = WC()->cart->get_totals();
            $cart_total                             = $get_totals['subtotal'];
            $cart_discount                          = $get_totals['discount_total'];
            $final_subtotal                         = $cart_total - $cart_discount;
            $subtotal                               = "<span class='whmc-subtotal-amount'>" . WC()->cart->get_cart_subtotal() . "</span>";
            $fragments['span.whmc-subtotal-amount'] = $subtotal;
            
            // Update Total Amount
            $cartTotal                                = '<span class="whmc-cart-total-amount">' . WC()->cart->get_total() . '</span>';
            $fragments['span.whmc-cart-total-amount'] = $cartTotal;

            // Update the Items Count In the Cart
            $fragments['.whmc-cart-qty-count']   = '<span class="whmc-cart-qty-count">' . esc_html__('Quantity: ', 'mini-cart-for-ajax') . WC()->cart->get_cart_contents_count() . '</span>';

            $fragments['span#topart_count_s'] = '<span id="topart_count_s">' . count(WC()->cart->get_cart()) . '</span>';
            
        $whmc_menu = get_option("whmc_menu");
        $whmc_option = get_option("whmc_option");
        $fcpcountmenu = isset($whmc_menu['fcp_countbegavior']) ? $whmc_menu['fcp_countbegavior'] : 'cartqty';

        $fcp_countbegavior = isset($whmc_option['fcp_countbegavior']) ? $whmc_option['fcp_countbegavior'] : 'cartqty';

        if($fcp_countbegavior == 'cartqty'){
            $footercartqty =  count(WC()->cart->get_cart());
        }else{
            $footercartqty = WC()->cart->get_cart_contents_count();
        }
        if($fcpcountmenu == 'cartqty'){
            $emucartqty =  count(WC()->cart->get_cart());
        }else{
            $emucartqty = WC()->cart->get_cart_contents_count();
        }

        $fragments["span#mini-cart-count_footer"] = '<span id="mini-cart-count_footer">' . $footercartqty . "</span>";
        $fragments["span.mini-cart-count"] = '<span class="mini-cart-count"><span class="cart_count_header">' . $emucartqty . "</span></span>";

            // Cart Basket Items Count
            $fragments['.whmc-item-count-wrap .whmc-cart-item-count'] = '<span class="whmc-cart-item-count">' . WC()->cart->get_cart_contents_count() . '</span>';
            
            if (WC()->cart->get_cart_contents_count() == 1) {
                $itemsname = esc_html__('item', 'mini-cart-for-ajax');
            } else {
                $itemsname = esc_html__('items', 'mini-cart-for-ajax');
            }
            
            $fragments['.mini-cart-item-number'] = '<span class="mini-cart-item-number">' . $itemsname . '</span>';

            return $fragments;
    }
    
    public function get_refreshed_fragments()
    {
        WC_AJAX::get_refreshed_fragments();
    }
    
    public function cart_remove_item()
    {
        $nonce = wp_create_nonce( 'whmc-nonce' );
        if ( ! wp_verify_nonce( $nonce, 'whmc-nonce' ) ) return;
        $cart_item_key = isset($_POST['cart_item_key']) ? sanitize_text_field(wp_unslash($_POST['cart_item_key'])) : null;

        if ( $cart_item_key ){
            WC()->cart->remove_cart_item( $cart_item_key );
        }

        $this->get_refreshed_fragments();
        
        die();
    }
    
    // AJAX handler for quantity update
    public function whmc_handle_cart_quantity_update() {
        // Security check
        if (!wp_verify_nonce($_POST['security'], 'whmc_update_cart')) {
            wp_send_json_error('Security check failed');
            return;
        }
        
        $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
        $quantity = intval($_POST['quantity']);
        
        if (!$cart_item_key) {
            wp_send_json_error('Invalid cart item key');
            return;
        }
        
        // Update cart quantity
        if ($quantity <= 0) {
            // Remove item if quantity is 0 or less
            $removed = WC()->cart->remove_cart_item($cart_item_key);
            if ($removed) {
                wp_send_json_success('Item removed from cart');
            } else {
                wp_send_json_error('Failed to remove item');
            }
        } else {
            // Update quantity
            $updated = WC()->cart->set_quantity($cart_item_key, $quantity, true);
            if ($updated) {
                wp_send_json_success('Cart updated successfully');
            } else {
                wp_send_json_error('Failed to update cart');
            }
        }
    }
    
    // Add JavaScript and CSS for quantity functionality
    public function whmc_add_quantity_scripts() {
        ?>
        <script type="text/javascript">
            jQuery(document).ready(function($) {
                
                // Initialize quantity controls
                function initQuantityControls() {
                    // Plus/Minus button click handler
                    $(document).off('click.whmc', '.whmc-qty-chng').on('click.whmc', '.whmc-qty-chng', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        var $button = $(this);
                        var $qtyDiv = $button.closest('.whmc-item-qty');
                        var $input = $qtyDiv.find('.whmc-qty');
                        var cartKey = $qtyDiv.data('cart-key');
                        var currentQty = parseInt($input.val());
                        var minQty = parseInt($input.attr('min'));
                        var maxQty = parseInt($input.attr('max'));
                        var newQty = currentQty;
                        
                        // Calculate new quantity
                        if ($button.hasClass('whmc-qty-plus') && currentQty < maxQty) {
                            newQty = currentQty + 1;
                        } else if ($button.hasClass('whmc-qty-minus') && currentQty > minQty) {
                            newQty = currentQty - 1;
                        }
                        
                        // Update if quantity changed
                        if (newQty !== currentQty) {
                            $input.val(newQty);
                            updateMiniCartQuantity(cartKey, newQty, $qtyDiv);
                        }
                    });
                    
                    // Direct input change handler
                    $(document).off('change.whmc blur.whmc', '.whmc-qty').on('change.whmc blur.whmc', '.whmc-qty', function() {
                        var $input = $(this);
                        var $qtyDiv = $input.closest('.whmc-item-qty');
                        var cartKey = $qtyDiv.data('cart-key');
                        var newQty = parseInt($input.val()) || 1;
                        var minQty = parseInt($input.attr('min'));
                        var maxQty = parseInt($input.attr('max'));
                        
                        // Validate quantity
                        if (newQty < minQty) {
                            newQty = minQty;
                        } else if (newQty > maxQty) {
                            newQty = maxQty;
                        }
                        
                        $input.val(newQty);
                        updateMiniCartQuantity(cartKey, newQty, $qtyDiv);
                    });
                }
                
                // AJAX function to update cart
                function updateMiniCartQuantity(cartKey, quantity, $qtyDiv) {
                    // Add loading state
                    $qtyDiv.addClass('whmc-updating');
                    $qtyDiv.find('.whmc-qty-loader').show();
                    
                    $.ajax({
                        type: 'POST',
                        url: wc_add_to_cart_params.ajax_url,
                        data: {
                            action: 'whmc_update_cart_quantity',
                            cart_item_key: cartKey,
                            quantity: quantity,
                            security: '<?php echo wp_create_nonce("whmc_update_cart"); ?>'
                        },
                        success: function(response) {
                            if (response.success) {
                                // Trigger WooCommerce cart fragments refresh
                                $(document.body).trigger('wc_fragment_refresh');
                            } else {
                                console.log('Update failed:', response.data);
                                location.reload(); // Fallback
                            }
                        },
                        error: function() {
                            console.log('AJAX error occurred');
                            location.reload(); // Fallback
                        },
                        complete: function() {
                                                    // Hide loader and remove updating state
                            setTimeout(function() {
                                $qtyDiv.removeClass('whmc-updating');
                                $qtyDiv.find('.whmc-qty-loader').hide();
                            }, 300); // Small delay for smooth transition

                        }
                    });
                }
                
                // Initialize on page load
                initQuantityControls();
                
                // Re-initialize after cart fragments update
                $(document.body).on('wc_fragments_refreshed wc_fragments_loaded', function() {
                    setTimeout(function() {
                        initQuantityControls();
                    }, 100);
                });
                
                // Re-initialize after WooCommerce add to cart
                $(document.body).on('added_to_cart', function() {
                    setTimeout(function() {
                        initQuantityControls();
                    }, 500);
                });
                
            });
        </script>

        <style>
            .whmc-item-qty {
                display: inline-flex;
                align-items: center;
                border: 1px solid #ddd;
                border-radius: 3px;
                height: 30px;
            }

            .whmc-qty-chng {
                cursor: pointer;
                padding: 8px 12px;
                background: #f8f8f8;
                border: none;
                transition: background-color 0.3s;
                user-select: none;
                height: 100%;
            }

            .whmc-qty-chng:hover {
                background: #e8e8e8;
            }

            .whmc-qty {
                width: 50px;
                text-align: center;
                border: none;
                border-left: 1px solid #ddd;
                border-right: 1px solid #ddd;
                padding: 8px 5px;
                margin: 0;
                background: #fff;
            }

            .whmc-qty:focus {
                outline: none;
                background: #fafafa;
            }

            .whmc-item-qty.whmc-updating {
                opacity: 0.6;
                pointer-events: none;
            }

            /* Remove number input arrows */
            .whmc-qty::-webkit-outer-spin-button,
            .whmc-qty::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }

            .whmc-qty[type=number] {
                -moz-appearance: textfield;
            }
            
            .whmc-item-qty {
                position: relative;
            }

            .whmc-item-qty.whmc-updating {
                opacity: 0.8;
            }

            .whmc-item-qty.whmc-updating .whmc-qty-chng {
                pointer-events: none;
                cursor: not-allowed;
                opacity: 0.5;
            }

            .whmc-item-qty.whmc-updating .whmc-qty {
                pointer-events: none;
                opacity: 0.5;
            }

            .whmc-qty-loader {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                display: none;
                z-index: 10;
                background: rgba(255, 255, 255, 0.95);
                border-radius: 6px;
                padding: 8px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .whmc-spinner {
                border: 3px solid rgba(51, 138, 231, 0.2);
                border-top: 3px solid #338AE7;
                border-right: 3px solid #f57298;
                border-radius: 50%;
                width: 24px;
                height: 24px;
                animation: whmc-spin 0.8s linear infinite;
            }

            @keyframes whmc-spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            .whmc-item-qty.whmc-updating .whmc-qty-loader {
                display: block !important;
            }

            /* Optional: Pulse effect */
            .whmc-qty-loader {
                animation: whmc-pulse 2s ease-in-out infinite;
            }

            @keyframes whmc-pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.8; }
            }
            .cart-item-data-field span.amount {
                font-size: 14px;
                line-height: 1;
            }
        </style>
        <?php
    }
    
    
}

new MCFWC_cartFrontend();