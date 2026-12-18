import { useState, useEffect } from "react";
import { useParams, Link } from "react-router-dom";
import Navbar from "../components/Navbar";
import api from "../services/api";
function ProductDetail(){
    const { id } = useParams();
    const [product, setProduct] = useState(null);
    //Get products
    const getProduct = async () => {
        try {
            const response = await api.get(`/product/${id}`);
            setProduct(response.data.data);
        } catch (error) {
            console.log(error.response?.data);
        }
    };
    useEffect(() => {
        getProduct();
    }, [id]);
    if(!product){
        return <div className="p-8 text-xl">Loading...</div>
    }
    return (
        <div className="min-h-screen bg-gray-100">
            <Navbar/>
            <div className="p-8">
                <div className="bg-white p-6 rounded-xl shadow max-w-2xl mx-auto">
                    <h1 className="text-2xl font-bold mb-6">Product Details</h1>
                    <div className="space-y-4">
                        <p>{product.id}</p>
                        <p>SKU:{product.sku}</p>
                        <p>Quantity:{product.quantity}</p>
                        <p>Low Stock:{product.low_stock}</p>
                        <p>Category:{product.category?.name || "No Category"}</p>
                    </div>
                    <Link to={"/products"}>Back to Products</Link>
                </div>
            </div>
        </div>
    )
}
export default ProductDetail;