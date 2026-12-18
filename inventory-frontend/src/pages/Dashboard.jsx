import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import api from "../services/api";
import Navbar from "../components/Navbar";

function Dashboard(){
    const [dashboard, setdashboard] = useState({
        total_products: 0,
        total_sales: 0,
        total_purchase: 0,
        total_revenue: 0,
    });
    //get dashboard
    const getDashboard = async () => {
        try {
            const response = await api.get("/dashboard");
            setdashboard(response.data.data);
        } catch (error) {
            console.log(error.response?.data);
        }
    };
    useEffect(() => {
        getDashboard();
    }, []);
    return (
        <div className="min-h-screen bg-white">
            <Navbar/>
            <div className="p-8">
                <h1 className="text-3xl font-bold mb-6">
                    Inventory Dashboard
                </h1>
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    {/* Total Products */}
                    <div className="bg-white p-6 rounded-xl shadow-lg">
                        <h2 className="text-gray-500">
                            Total Products
                        </h2>
                        <p className="text-3xl font-bold text-blue-600">
                            {dashboard.total_products}
                        </p>
                    </div>
                    {/* Total Sales */}
                    <div className="bg-white p-6 rounded-xl shadow-lg">
                        <h2 className="text-gray-500">
                            Total Sales
                        </h2>
                        <p className="text-3xl font-bold text-green-600">
                            {dashboard.total_sales}
                        </p>
                    </div>
                    {/* Total Purchases */}
                    <div className="bg-white p-6 rounded-xl shadow-lg">
                        <h2 className="text-gray-500">
                            Total Purchases
                        </h2>
                        <p className="text-3xl font-bold text-orange-600">
                            {dashboard.total_purchase}
                        </p>
                    </div>
                    {/* Total Revenue */}
                    <div className="bg-white p-6 rounded-xl shadow-lg">
                        <h2 className="text-gray-500">
                            Total Revenue
                        </h2>
                        <p className="text-3xl font-bold text-purple-600">
                            ${Number(dashboard.total_revenue).toFixed(2)}
                        </p>
                    </div>
                </div>
                <div className="mt-8">
                    <Link
                        to="/products"
                        className="bg-blue-600 text-white px-5 py-3 rounded-lg"
                    >
                        Manage Products
                    </Link>
                </div>
            </div>
        </div>
    )
}
export default Dashboard;