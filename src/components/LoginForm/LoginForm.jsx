import React ,{useState} from 'react';
import './LoginForm.css';
import { MdAttachEmail} from "react-icons/md";
import { FaLock } from "react-icons/fa";
import axios from "axios";

const LoginForm = () =>{
  const handleLogin = async(e)=>{
    e.preventDefault();

    try{
      const response = await axios.post("http://127.0.0.1:8000/api/login",
      {
        email : email,
        password : password,
      }
      );
      console.log(response.data)
    
  }catch(error){
    console.error(error);

  }
};
  const [email, setEmail] = useState("");
  const [password ,setPassword] = useState("");
  return(
    <div className='wrapper'>
<form onSubmit={handleLogin}>
<h1>Login</h1>
<div className="input-box">
  <input type="text" placeholder='User Email' required value={email} onChange={(e)=>setEmail(e.target.value)}/>
  <MdAttachEmail className='icon' />
</div>
<div className="input-box">
  <input type="password" placeholder ='User Password' required value={password} onChange={(e)=>setPassword(e.target.value)}/>
  <FaLock className ='icon' />

</div>
<div className="remember-forgot">
  <label><input type ="checkbox" />Remember Me</label>
<a href="#">Forgot Password?</a>
</div>
<button type ="submit">Login</button>
<div className="register-link">
  <p>
    Don't have  an account?<a href='#'>Register</a>
  </p>

</div>
</form>
    </div>
  );
};
export default LoginForm;