
import { useState } from "react";
import api from "../services/api";

function ProductForm({ getProducts }) {

    const [name, setName] = useState("");
    const [sku, setSku] = useState("");
    const [price, setPrice] = useState("");
    const [quantity, setQuantity] = useState("");
    const [low_stock, setLowStock] = useState("5");
    const [category_id, setCategoryId] = useState("");

    const addProduct = async (e) => {

        e.preventDefault();

        try {
            await api.post("/products", {
                name: name,
                sku: sku,
                price: price,
                quantity: quantity,
                low_stock: low_stock,
                category_id: category_id,
            });

            alert("Product Added Successfully!");

            // Clear Form
            setName("");
            setSku("");
            setPrice("");
            setQuantity("");
            setLowStock("5");
            setCategoryId("");

            // Refresh Product List
            getProducts();

        } catch (error) {
            console.log(error.response?.data);
            alert("Failed to Add Product!");
        }
    };

    return (
        <div className="bg-white p-6 rounded-xl shadow mb-8">

            <h2 className="text-xl font-bold mb-4">
                Add New Product
            </h2>

            <form onSubmit={addProduct}>

                <input
                    type="text"
                    placeholder="Product Name"
                    value={name}
                    onChange={(e) => setName(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3"
                    required
                />

                <input
                    type="text"
                    placeholder="SKU"
                    value={sku}
                    onChange={(e) => setSku(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3"
                    required
                />

                <input
                    type="number"
                    placeholder="Price"
                    value={price}
                    onChange={(e) => setPrice(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3"
                    required
                />

                <input
                    type="number"
                    placeholder="Quantity"
                    value={quantity}
                    onChange={(e) => setQuantity(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3"
                    required
                />

                <input
                    type="number"
                    placeholder="Low Stock"
                    value={low_stock}
                    onChange={(e) => setLowStock(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3"
                    required
                />

                <input
                    type="number"
                    placeholder="Category ID"
                    value={category_id}
                    onChange={(e) => setCategoryId(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-3"
                    required
                />

                <button
                    type="submit"
                    className="bg-blue-600 text-white px-5 py-3 rounded-lg"
                >
                    Add Product
                </button>

            </form>

        </div>
    );
}

export default ProductForm;

