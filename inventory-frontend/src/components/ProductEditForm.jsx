// import { useState, useEffect } from "react";
// import api from "../services/api";

// function ProductEditForm({ editProduct, getProducts, setEditProduct}){

//     const [name, setName] = useState("");
//     const [sku, setSku] = useState("");
//     const [price, setPrice] = useState("");
//     const [quantity, setQuantity] = useState("");
//     const [low_stock, setLowStock] = useState("");
//     const [category_id, setCategoryId] = useState("");
//     //show selected products data
//     useEffect(() => {
//         if(editProduct){
//             setName(editProduct.name);
//             setSku(editProduct.sku);
//             setPrice(editProduct.price);
//             setQuantity(editProduct.quantity);
//             setLowStock(editProduct.low_stock);
//             setCategoryId(editProduct.category_id);

//         }
//     }, [editProduct]);

//     //updated products
//     const updateProduct = async (e) => {
//         e.prevenDefault();
//         try {
//             await api.put(`/products/${editProduct}`,{
//                 name,
//                 sku,
//                 price,
//                 quantity,
//                 low_stock,
//                 category_id,
//             });
//             alert("Product Updated Successfully!");
//             setEditProduct(null);
//             getProducts();
//         } catch (error) {
//             console.log(error.response?.data);
//             alert("Failed to Update Product!");
//         }
//     };
//     if(!editProduct){
//         return null;
//     }
//     return (
//         <div className="bg-white p-6 rounded-xl shadow mb-8">
//             <h2 className="text-xl font-bold mb-4">Edit Product</h2>    
//         </div>
//     )
// }
// export default ProductEditForm;

import { useState, useEffect } from "react";
import api from "../services/api";

function ProductEditForm({ editProduct, getProducts, setEditProduct }) {

    const [name, setName] = useState("");
    const [sku, setSku] = useState("");
    const [price, setPrice] = useState("");
    const [quantity, setQuantity] = useState("");
    const [low_stock, setLowStock] = useState("");
    const [category_id, setCategoryId] = useState("");

    // Show selected product data
    useEffect(() => {
        if (editProduct) {
            setName(editProduct.name);
            setSku(editProduct.sku);
            setPrice(editProduct.price);
            setQuantity(editProduct.quantity);
            setLowStock(editProduct.low_stock);
            setCategoryId(editProduct.category_id);
        }
    }, [editProduct]);

    // Update Product
    const updateProduct = async (e) => {
        e.preventDefault();

        try {
            await api.put(`/products/${editProduct.id}`, {
                name,
                sku,
                price,
                quantity,
                low_stock,
                category_id,
            });

            alert("Product Updated Successfully!");

            setEditProduct(null);
            getProducts();

        } catch (error) {
            console.log(error.response?.data);
            alert("Failed to Update Product!");
        }
    };

    if (!editProduct) {
        return null;
    }

    return (
        <div className="bg-white p-6 rounded-xl shadow mb-8">

            <h2 className="text-xl font-bold mb-4">
                Edit Product
            </h2>

            <form onSubmit={updateProduct}>

                <input type="text" placeholder="Product Name"
                    value={name}
                    onChange={(e) => setName(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3" required />

                <input type="text" placeholder="SKU"
                    value={sku}
                    onChange={(e) => setSku(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3" required />

                <input type="number" placeholder="Price"
                    value={price}
                    onChange={(e) => setPrice(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3" required />

                <input type="number" placeholder="Quantity"
                    value={quantity}
                    onChange={(e) => setQuantity(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3" required />

                <input type="number" placeholder="Low Stock"
                    value={low_stock}
                    onChange={(e) => setLowStock(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3" required />

                <input type="number" placeholder="Category ID"
                    value={category_id}
                    onChange={(e) => setCategoryId(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3" required />

                <button type="submit"
                    className="bg-green-600 text-white px-5 py-3 rounded-lg">
                    Update Product
                </button>

                <button type="button"
                    onClick={() => setEditProduct(null)}
                    className="bg-gray-500 text-white px-5 py-3 rounded-lg ml-3">
                    Cancel
                </button>

            </form>
        </div>
    );
}

export default ProductEditForm;


