
import { useState, useEffect } from "react";
import api from "../services/api";

function ProductForm({ getProducts, editProduct, setEditProduct }) {

    //filter category
    const [categories, setCategories] = useState([]);
    const getCategories = async () => {
        try {
            const response = await api.get("/categories");
            setCategories(response.data.data);
        } catch (error) {
            console.log(error.response?.data);
        }
    };

    useEffect(() => {
        getCategories();
    }, []);

    const [name, setName] = useState("");
    const [sku, setSku] = useState("");
    const [price, setPrice] = useState("");
    const [quantity, setQuantity] = useState("");
    const [low_stock, setLowStock] = useState("5");
    const [category_id, setCategoryId] = useState("");

    // Show Product Data when Edit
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

    // Add and Update Product
    const saveProduct = async (e) => {
        e.preventDefault();

        try {
            const data = {
                name,
                sku,
                price,
                quantity,
                low_stock,
                category_id,
            };

            if (editProduct) {
                await api.put(`/products/${editProduct.id}`, data);
                alert("Product Updated Successfully!");
            } else {
                await api.post("/products", data);
                alert("Product Added Successfully!");
            }

            // Clear Form
            setName("");
            setSku("");
            setPrice("");
            setQuantity("");
            setLowStock("5");
            setCategoryId("");
            setEditProduct(null);

            // Refresh Product List
            getProducts();

        } catch (error) {
            console.log(error.response?.data);
            alert("Failed to Save Product!");
        }
    };

    // Cancel Edit
    const cancelEdit = () => {
        setName("");
        setSku("");
        setPrice("");
        setQuantity("");
        setLowStock("5");
        setCategoryId("");
        setEditProduct(null);
    };

    return (
        <div className="bg-white p-4 rounded-xl shadow mb-8 max-w-4xl">

            <h2 className="text-xl font-bold mb-4">
                {editProduct ? "Edit Product" : "Add New Product"}
            </h2>

            <form onSubmit={saveProduct}>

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
                <select value={category_id} onChange={(e) => setCategoryId(e.target.value)}
                className="w-full border p-3 rounded-lg mb-3">
                <option value="">Select Categories</option>
                {categories.map((category) => (
                    <option key={category.id} value={category.id}>
                        {category.name}
                    </option>
                ))}
                </select>

                <button
                    type="submit"
                    className="bg-blue-600 text-white px-5 py-3 rounded-lg"
                >
                    {editProduct ? "Update Product" : "Add Product"}
                </button>

                {editProduct && (
                    <button
                        type="button"
                        onClick={cancelEdit}
                        className="bg-gray-500 text-white px-5 py-3 rounded-lg ml-3"
                    >
                        Cancel
                    </button>
                )}

            </form>
        </div>
    );
}

export default ProductForm;
