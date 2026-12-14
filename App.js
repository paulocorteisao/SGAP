const express = require("express")
const app = express()
const { engine } = require("express-handlebars")
const sequelize = require("./models/conexao_db")
const Sequelize = require("./models/conexao_db")
const Post = require("./models/tabelas")

//
app.use(express.urlencoded({extended:true}))
app.use(express.json())

//Configurações do handlebars
app.engine("handlebars", engine({defaultLayout: "main"}))
app.set("view engine", "handlebars")
app.set("views", "./views")

//Rotas
app.get("/cadastro", function(req, res){
    res.render("formulario")
})

app.post("/guardar", function(req, res){
    Post.create({
        titulo: req.body.titulo,
        conteudo: req.body.conteudo
    }).then(function(){
        res.send("Guardado com sucesso na base de dados!")
    }).catch(function(erro){
        res.send("Erro ao guardar! Erro: "+erro)
    })
})

app.listen("3000", function(){
    console.log("Servidor no ar na porta 3000!")
})

