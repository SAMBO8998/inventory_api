import { useState } from "react";
import { useNavigate } from "react-router-dom";
import api from "../services/api";
function Login(){
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const navigate = useNavigate();
    const handleLogin = async (e) => {
        e.preventDefault();
        try {
            const response = await api.post("/login", {
                email: email,
                password: password,
            })
            //save token
            localStorage.setItem("token", response.data.token);
            alert("Login successfully");
            navigate("/dashboard");
        } catch (error) {
            console.log(error.response?.data);
            alert("Login Failed");
        }
    };
    return (
        <div className="min-h-screen bg-gray-100 flex items-center justify-center">
            <form onSubmit={handleLogin} className="bg-white p-8 rounded-xl shadow-lg w-96">
                <h1 className="text-2xl font-bold text-center mb-6">
                    Inventory Login
                </h1>
                <input
                    type="email"
                    placeholder="Email"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-4"
                    required/>
                <input
                    type="password"
                    placeholder="Password"
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    className="w-full border p-3 rounded-lg mb-4"
                    required
                />
                <button
                    type="submit"
                    className="w-full bg-blue-600 text-white p-3 rounded-lg"
                >Login</button>
            </form>
        </div>
    )
}
export default Login;