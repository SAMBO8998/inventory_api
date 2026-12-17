import { useState, useEffect } from "react";
import api from "../services/api";
import Navbar from "../components/Navbar";
import ProductForm from "../components/ProductForm";
import ProductList from "../components/ProductList";
function Products() {
    const [products, setProducts] = useState([]);
    const [editProduct, setEditProduct] = useState(null);
    // Get Products
    const getProducts = async () => {
        try {
            const response = await api.get("/products");
            setProducts(response.data.data);
        } catch (error) {
            console.log(error.response?.data);
        }
    };
    useEffect(() => {
        getProducts();
    }, []);
    return (
        <div className="min-h-screen bg-gray-100">
            <Navbar />
            <div className="p-8">
                <h1 className="text-3xl font-bold mb-6">
                    Product Management
                </h1>
                <ProductForm
                    getProducts={getProducts}
                    editProduct={editProduct}
                    setEditProduct={editProduct}
                />
                <ProductList
                    Products={products}
                    getProducts={getProducts}
                    setEditProduct={setEditProduct}
                />
            </div>
        </div>
    );
}
export default Products;
