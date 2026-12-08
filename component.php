<?php
// function for showing the products
function component($productname,$productoldprice,$productprice,$productimg,$info,$productid){
    $element='<div class="col-md-3 col-sm-6 my-3 my-md-0">
    <form method="post">
        <div class="card shadow mt-5
        ">
            <div>
                <img src="./'.$productimg.'" alt="img1" class="img-fluid card-img-top">
            </div>
            <div class="card-body">
                <h5 class="card-title">'.$productname.'</h5>
                <h6>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </h6>
                <p class="card-text">
                '.$info.'
                </p>
                <h5>
                    <small><s class="text-secondary">₱'.$productoldprice.'</s></small>
                    <span>'.$productprice.'</span>
                </h5>
                <button type="submit" name="add" class="btn btn-primary my-3">
                Add to Cart <i class="fas fa-shopping-cart"></i>
                </button>
                <input type="hidden" name="product_id" value="'.$productid.'">
            </div>
        </div>
    </form>
</div>';
echo $element;
}

// Add one unit to a product already in the cart, or create a new cart item.
function addToCart($productid){
    if(!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])){
        $_SESSION['cart'] = array();
    }

    foreach($_SESSION['cart'] as &$item){
        if((string)$item['product_id'] === (string)$productid){
            $item['quantity'] = isset($item['quantity']) ? (int)$item['quantity'] + 1 : 2;
            unset($item);
            return;
        }
    }
    unset($item);

    $_SESSION['cart'][] = array(
        'product_id' => $productid,
        'quantity' => 1
    );
}

function cartCount(){
    $count = 0;
    if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $item){
            $count += isset($item['quantity']) ? (int)$item['quantity'] : 1;
        }
    }
    return $count;
}

// function for showing all the product from user cart
function cartElement($productimg,$productname,$productprice,$productid,$quantity){
    $element = '<form action="cart.php?action=remove&id='.$productid.'" method="POST" >
    <div class="border rounded mb-3">
        <div class="row bg-white">
            <div class="col-md-3">
                <img src="./'.$productimg.'" alt="image1">
            </div>
            <div class="col-md-6">
                <h5 class="pt-2">'.$productname.'</h5>
                <small class="text-secondary">Seller: Craig Ben Cadag</small>
                <h5 class="pt-2">₱'.$productprice.'</h5>
                <button type="submit" name="buy" class="btn btn-warning">
                Buy</button>
                <input type="hidden" name="product_id" value="'.$productid.'">
                <button type="submit" class="btn btn-danger mx-2" name="remove">Remove</button>
            </div>
            <div class="col-md-3">
                <div>
                    <label for="quantity-'.$productid.'" class="form-label mt-3">Quantity</label>
                    <input id="quantity-'.$productid.'" type="number" name="quantity" value="'.$quantity.'" min="1" class="form-control">
                    <button type="submit" name="update_cart" class="btn btn-primary mt-2">Update</button>
                </div>
            </div>
        </div>
    </div>
</form>';
echo $element;
}
// function for showing all the product from user orders
function OrdersElement($orderimg,$productname,$email,$fullname,$address,$productprice,$seller,$orderid){
    $element = '<form action="cart.php?" method="GET" >
    <div class="border rounded mb-3 w-25%">
        <div class="row bg-white">
            <div class="col-md-3">
                <img src='.$orderimg.' alt="image1" style="margin:20px">
            </div>
            <div class="col-md-6" style="margin:10px">
                <h5 class="pt-2">'.$productname.'</h5>
                <small class="text-secondary">Email: '.$email.'</small><br>
                <small class="text-secondary">Fullname: '.$fullname.'</small><br>
                <small class="text-secondary">Address: '.$address.'</small><br>
                <small class="text-secondary">Seller: '.$seller.'</small><br>
                <h5 class="pt-2">₱'.$productprice.'</h5>
            </div>
        </div>
    </div>
</form>';
echo $element;
}
?>