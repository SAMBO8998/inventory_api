import api from "../services/api";
import { Link } from "react-router-dom";
function ProductList({Products, getProducts, setEditProduct}) {
    //delete product
    const deleteproducts = async (id) => {
        const confirmdelete = window.confirm("Are you sure you want to delete this product?");
        if(confirmdelete){
            try {
                await api.delete(`/products/${id}`);
                alert("Products Deleted Successfully");
                getProducts();
            } catch (error) {
                console.log(error.response?.data);
                alert("Failed to Delete Product");
            }
        }
    }
    return (
        <div className="bg-white p-6 rounded-xl shadow overflow-x-auto">
            <h2 className="text-xl font-bold mb-4">
                Product List
            </h2>
            <table className="w-full border">
                <thead className="bg-gray-300">
                    <tr>
                        <th className="border p-3">ID</th>
                        <th className="border p-3">Name</th>
                        <th className="border p-3">SKU</th>
                        <th className="border p-3">Price</th>
                        <th className="border p-3">Quantity</th>
                        <th className="border p-3">Low Stock</th>
                        <th className="border p-3">Category</th>
                        <th className="border p-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    {Products.map((product) => {
                        return (
                            <tr className="" key={product.id}>
                                <td className="border p-2">{product.id}</td>
                                <td className="border p-2">{product.name}</td>
                                <td className="border p-2">{product.sku}</td>
                                <td className="border p-2">{product.price}</td>
                                <td className="border p-2">{product.quantity}</td>
                                <td className="border p-2">{product.low_stock}</td>
                                <td className="border p-2">{product.category?.name || "No Category"}</td>
                                <td className="border p-2 text-center"><button onClick={() => deleteproducts(product.id)} className="bg-red-600 text-white px-3 py-1.5 rounded me-3">Delete</button>
                                <button
                                onClick={() => setEditProduct(product)}
                                className="bg-yellow-500 text-white px-3 py-1.5 rounded me-3">Edit</button>
                                <Link to={`/products/${product.id}`} className="bg-blue-400 px-2 py-1.5 rounded text-white">View</Link></td>
                                
                            </tr>
                            
                        )
                    })}
                </tbody>
            </table>
        </div>
    );
}
export default ProductList;

