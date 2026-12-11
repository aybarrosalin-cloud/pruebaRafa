import userService from "../service/user.service";

class userController {
  async getUsers(req, res) {
    try {
      const getUsers = await userService.findByAll(); // igual que select * from users
      return res.status(200).json({
        success: true,
        data: getUsers,
      });
    } catch (error) {
      console.log(error);
    }
  }

  async saveUser(req, res) {
    try {
      const user = await userService.saveUser(req.body); // igual que insert into users
      return res.status(200).json({
        success: true,
        data: user,
      });
    } catch (error) {
      console.log(error);
    }
  }
}
