
USE por_biblio;

-- =====================================
-- 1. CADASTRO DE CATEGORIAS
-- =====================================

INSERT INTO tb_categoria (nome, descricao) VALUES
('Romance', 'Livros de histórias românticas'),
('Aventura', 'Livros de aventura e exploração'),
('Ficção', 'Livros de histórias fictícias'),
('Didático', 'Livros utilizados para estudos'),
('Suspense', 'Livros de mistério e suspense');


-- =====================================
-- 2. CADASTRO DE LIVROS
-- =====================================

INSERT INTO tb_livro
(titulo, autor, editor, ano, isbn, foto, quantidade, disponivel, tb_categoria_idcategoria)
VALUES
('Dom Casmurro', 'Machado de Assis', 'Principis', 1899, '9788594318241', '', 5, 1, 1),
('O Pequeno Príncipe', 'Antoine de Saint-Exupéry', 'Agir', 1943, '9788522031445', '', 8, 1, 2),
('A Ilha do Tesouro', 'Robert Louis Stevenson', 'FTD', 1883, '9788532290125', '', 3, 1, 2),
('Matemática Básica', 'José Ruy Giovanni', 'FTD', 2015, '9788596000008', '', 10, 1, 4),
('O Alienista', 'Machado de Assis', 'Principis', 1882, '9786550970100', '', 4, 1, 3);


-- =====================================
-- 3. CADASTRO DE LEITORES
-- =====================================

INSERT INTO tb_leitor
(nome, email, telefone, foto)
VALUES
('Ana Silva', 'ana@email.com', '62999990001', ''),
('Pedro Santos', 'pedro@email.com', '62999990002', ''),
('Maria Oliveira', 'maria@email.com', '62999990003', ''),
('João Costa', 'joao@email.com', '62999990004', ''),
('Lucas Souza', 'lucas@email.com', '62999990005', '');


-- =====================================
-- 4. CADASTRO DE EMPRÉSTIMOS
-- =====================================

INSERT INTO tb_emprestimo
(data_emprestimo, data_prevista, data_devolucao, status, idleitor, idlivro)
VALUES
('2026-11-20', '2026-12-04', NULL, 'Em andamento', 1, 1),
('2026-11-21', '2026-12-05', '2026-11-25', 'Devolvido', 2, 2),
('2026-11-22', '2026-12-06', NULL, 'Em andamento', 3, 3),
('2026-11-23', '2026-12-07', NULL, 'Em andamento', 4, 4),
('2026-11-24', '2026-12-08', '2026-11-27', 'Devolvido', 5, 5);
