import { useEffect, useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import api from "../services/api";
function Navbar(){
    const [user, setuser] = useState(null);
    const navigate = useNavigate();

    //get User
    const getUser = async () => {
        try {
            const response = await api.get("/user");
            setuser(response.data);
        } catch (error) {
            console.log(error.response?.data);
        }
    };
    useEffect(() => {
        getUser();
    }, []);

    //Logout
    const handleLogout = async () => {
        try {
            await api.post("/logout");
        } catch (error) {
            console.log(error.response?.data);
        } finally {
            localStorage.removeItem("token");
            navigate("/")
        }
    };
    return (
        <nav className="bg-gray-900 text-white p-4">
            <div className="max-w-7xl mx-auto flex justify-between items-center">
                <h1 className="text-xl font-bold">
                    Inventory System
                </h1>
                <div className="flex items-center gap-6">
                    <Link to={"/dashboard"}>
                        Dashboard
                    </Link>
                    <Link to={"/products"}>
                        Products
                    </Link>
                    <span>
                        {user?.name}
                    </span>
                    <button
                        onClick={handleLogout}
                        className="bg-red-600 px-4 py-2 rounded-lg">
                        Logout
                    </button>
                </div>
            </div>
        </nav>
    )
}
export default Navbar;