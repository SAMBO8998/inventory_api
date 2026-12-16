import { useState, useEffect } from "react";
import api from "../services/api";
import Navbar from "../components/Navbar";
import ProductForm from "../components/ProductForm";
import ProductList from "../components/ProductList";
import ProductEditForm from "../components/ProductEditForm";

function Products(){
    const [products, setproducts] = useState([]);
    //edit
    const [editProduct, setEditProduct] = useState(null);
    //get products
    const getproducts = async () => {
        try {
            const response = await api.get("/products");
            setproducts(response.data.data);
        } catch (error) {
            console.log(error.response?.data);
        }
    };
    useEffect(() => {
        getproducts();
    }, []);
    return (
        <div className="min-h-screen bg-gray-100">
            <Navbar/>
            <div className="p-8">
                <h1 className="text-3xl font-bold mb-6">Product Management</h1>
                <ProductForm getproducts={getproducts}/>
                <ProductList
                    Products={products}
                    getProducts={getproducts}
                />  
                <ProductEditForm
                editProduct={editProduct}
                getProducts={getproducts}
                setEditProduct={setEditProduct}
                
                />
            </div>
        </div>
    )
}
export default Products;

