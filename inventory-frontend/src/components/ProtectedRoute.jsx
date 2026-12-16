// បើមិនមាន Token អ្នកប្រើប្រាស់មិនអាចចូល Dashboard ឬ Products បានទេ។
import { Navigate, Outlet } from "react-router-dom";
function ProtectRoute() {
    const token = localStorage.getItem("token");
    if(!token){
        return <Navigate to="/"/>
    }
    return <Outlet/>
}
export default ProtectRoute;